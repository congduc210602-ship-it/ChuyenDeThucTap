<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Table;
use App\Models\Coupon;
use App\Models\Customer; // <--- Import Model Customer
use Illuminate\Support\Facades\DB;
use App\Events\PaymentQrRequested;
use App\Events\OrderCreated;
use App\Events\OrderStatusUpdated;
use App\Events\OrderItemUpdated;
use Carbon\Carbon;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validate dữ liệu
        $request->validate([
            'cart' => 'required|array|min:1',
            'cart.*.id' => 'required|exists:products,id',
            'cart.*.quantity' => 'required|integer|min:1',
            'cart.*.price' => 'required|numeric',
            'coupon_code' => 'nullable|string|exists:coupons,code',
            'customer_id' => 'nullable|exists:customers,id', // Validate khách hàng
            'use_points' => 'nullable|boolean' // Khách có muốn dùng điểm không
        ]);

        $cart = $request->input('cart');
        $tableId = $request->input('table_id');
        $couponCode = $request->input('coupon_code');
        $customerId = $request->input('customer_id');
        $usePoints = $request->input('use_points', false);

        // --- CẤU HÌNH TÍCH ĐIỂM ---
        $POINT_CONVERSION_RATE = 1000; // 1 điểm = 1.000 VNĐ (Khi trừ tiền)
        $EARN_POINT_RATE = 10000;      // Mua 10.000 VNĐ được tích 1 điểm

        try {
            DB::beginTransaction();

            $totalAmount = 0;
            $couponDiscount = 0; // Giảm giá từ Coupon
            $pointsDiscount = 0; // Giảm giá từ Điểm
            $pointsUsed = 0;     // Số điểm đã dùng
            $pointsEarned = 0;   // Số điểm tích được
            $orderDetailsData = [];

            // --- 2. XỬ LÝ MÃ GIẢM GIÁ (COUPON) ---
            $coupon = null;
            $allowedProductIds = [];

            if ($couponCode) {
                $coupon = Coupon::where('code', $couponCode)->first();
                if ($coupon) {
                    if ($coupon->quantity <= 0) throw new \Exception("Mã giảm giá đã hết lượt sử dụng!");
                    if (Carbon::now()->gt($coupon->expires_at)) throw new \Exception("Mã giảm giá đã hết hạn!");
                    $allowedProductIds = $coupon->products->pluck('id')->toArray();
                }
            }

            // --- 3. DUYỆT GIỎ HÀNG & TÍNH TIỀN ---
            foreach ($cart as $item) {
                $product = Product::find($item['id']);

                if ($product) {
                    $itemPrice = $item['price'];
                    $itemTotal = $itemPrice * $item['quantity'];
                    $totalAmount += $itemTotal;

                    // Tính giảm giá Coupon cho từng món
                    if ($coupon) {
                        if (empty($allowedProductIds) || in_array($product->id, $allowedProductIds)) {
                            $discountForThisItem = ($itemTotal * $coupon->percent) / 100;
                            $couponDiscount += $discountForThisItem;
                        }
                    }

                    // Lưu data để tạo OrderDetail sau này
                    $orderDetailsData[] = [
                        'product_id' => $product->id,
                        'quantity'   => $item['quantity'],
                        'price'      => $itemPrice,
                        'size'       => $item['size'] ?? null,
                        'toppings'   => json_encode($item['toppings'] ?? []),
                        'options'    => json_encode([
                            'sugar' => $item['sugar'] ?? '100%',
                            'ice'   => $item['ice']   ?? '100%'
                        ]),
                    ];
                }
            }

            // --- 4. 🔥 XỬ LÝ ĐIỂM TÍCH LŨY (LOYALTY POINTS) ---
            $customer = null;
            if ($customerId) {
                $customer = Customer::find($customerId);
                
                // Nếu khách muốn dùng điểm để thanh toán
                if ($usePoints && $customer && $customer->points > 0) {
                    // Số tiền còn lại sau khi trừ Coupon
                    $remainingAmount = max(0, $totalAmount - $couponDiscount);
                    
                    // Quy đổi điểm ra tiền (VD: 50 điểm * 1000 = 50.000đ)
                    $maxDiscountByPoints = $customer->points * $POINT_CONVERSION_RATE;

                    if ($maxDiscountByPoints >= $remainingAmount) {
                        // Điểm dư sức trả hết -> Trừ bằng đúng số tiền cần trả
                        $pointsDiscount = $remainingAmount;
                        // Tính số điểm cần trừ (làm tròn lên)
                        $pointsUsed = ceil($remainingAmount / $POINT_CONVERSION_RATE);
                    } else {
                        // Dùng hết sạch điểm vẫn chưa đủ
                        $pointsDiscount = $maxDiscountByPoints;
                        $pointsUsed = $customer->points;
                    }
                }
            }

            // Tổng giảm giá = Coupon + Điểm
            $totalDiscount = $couponDiscount + $pointsDiscount;
            
            // Số tiền khách phải trả cuối cùng
            $finalTotal = max(0, $totalAmount - $totalDiscount);


            // --- 5. TRỪ SỐ LƯỢNG MÃ GIẢM GIÁ ---
            if ($coupon && $couponDiscount > 0) {
                $coupon->decrement('quantity');
            }

            // --- 6. TẠO ĐƠN HÀNG (ORDER) ---
            $order = Order::create([
                'invoice_code'    => 'POS-' . strtoupper(uniqid()),
                'total_amount'    => $finalTotal,      // Giá sau khi giảm tất cả
                'discount_amount' => $totalDiscount,   // Tổng giảm (Coupon + Point)
                'coupon_code'     => $couponCode,
                'status'          => 'pending',
                'payment_method'  => $request->input('payment_method', 'cash'),
                'user_id'         => auth('api')->id() ?? 1,
                'customer_id'     => $customerId,      // 🔥 Lưu khách hàng
                'table_id'        => $tableId,
            ]);

            // --- 7. TẠO CHI TIẾT (ORDER DETAILS) ---
            foreach ($orderDetailsData as $detail) {
                OrderDetail::create([
                    'order_id'   => $order->id,
                    'product_id' => $detail['product_id'],
                    'quantity'   => $detail['quantity'],
                    'price'      => $detail['price'],
                    'size'       => $detail['size'],
                    'toppings'   => $detail['toppings'],
                    'options'    => $detail['options'],
                ]);
            }

            // --- 8. CẬP NHẬT TRẠNG THÁI BÀN ---
            if ($tableId) {
                Table::where('id', $tableId)->update(['status' => 'occupied']);
            }

            // --- 9. 🔥 CẬP NHẬT ĐIỂM CHO KHÁCH HÀNG ---
            if ($customer) {
                // A. Trừ điểm đã dùng
                if ($pointsUsed > 0) {
                    $customer->decrement('points', $pointsUsed);
                }

                // B. Cộng điểm mới (Tính trên số tiền thực trả)
                if ($finalTotal > 0) {
                    $pointsEarned = floor($finalTotal / $EARN_POINT_RATE);
                    if ($pointsEarned > 0) {
                        $customer->increment('points', $pointsEarned);
                    }
                }
            }

            DB::commit();

            // Bắn tín hiệu sang Bếp
            broadcast(new OrderCreated($order));

            return response()->json([
                'success'       => true,
                'message'       => 'Thanh toán thành công!',
                'invoice_code'  => $order->invoice_code,
                'total'         => $finalTotal,
                'discount'      => $totalDiscount,
                // Trả về thông tin điểm để App hiển thị
                'points_used'   => $pointsUsed,
                'points_earned' => $pointsEarned,
                'customer_name' => $customer ? $customer->name : null
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Lỗi server: ' . $e->getMessage()
            ], 500);
        }
    }

    public function requestQr(Request $request)
    {
        $amount = $request->input('amount');
        broadcast(new PaymentQrRequested([
            'amount' => $amount,
            'qr_text' => "Thanh toan POS " . date('Hm'),
        ]));
        return response()->json(['success' => true]);
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::find($id);

        if ($order) {
            $order->status = $request->status;
            $order->save();
            $order->details()->update(['status' => 'completed']);
            $order = $order->refresh()->load(['table', 'details.product']);
            broadcast(new OrderStatusUpdated($order));
        }

        return response()->json(['success' => true]);
    }

    public function getTodayOrders()
    {
        $orders = Order::whereDate('created_at', Carbon::today())
            ->with(['table', 'details.product', 'customer']) // Load thêm customer để hiện tên khách
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($orders);
    }

    public function clearTable($id)
    {
        $order = Order::with(['details', 'table'])->find($id);

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy đơn hàng!'], 404);
        }

        $pendingItems = $order->details->filter(function ($detail) {
            return $detail->status !== 'completed' && $detail->status !== 'cancelled';
        });

        if ($pendingItems->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Bàn này chưa lên đủ món! Vui lòng hoàn thành hoặc hủy món trước khi dọn.'
            ], 400);
        }

        try {
            DB::beginTransaction();
            if ($order->table) {
                $order->table->update(['status' => 'available']);
            }
            $order->update(['status' => 'completed']);
            DB::commit();

            return response()->json(['success' => true, 'message' => 'Đã dọn bàn thành công.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }

    public function updateItemStatus(Request $request, $itemId)
    {
        $detail = OrderDetail::find($itemId);

        if ($detail) {
            $detail->status = 'completed';
            $detail->save();

            broadcast(new OrderItemUpdated($detail));

            $order = $detail->order;
            $pendingCount = $order->details()->where('status', '!=', 'completed')->count();
            $isOrderCompleted = false;

            if ($pendingCount == 0) {
                $order->status = 'completed';
                $order->save();
                broadcast(new OrderStatusUpdated($order));
                $isOrderCompleted = true;
            }

            return response()->json([
                'success' => true,
                'is_order_completed' => $isOrderCompleted
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Item not found'], 404);
    }
}