<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Pusher\Pusher;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function createPaymentUrl(Request $request)
    {
        $request->validate([
            'order_id' => 'required',
            'amount' => 'required|numeric'
        ]);

        $vnp_TmnCode = env('VNP_TMN_CODE');
        $vnp_HashSecret = env('VNP_HASH_SECRET');
        $vnp_Url = env('VNP_URL');
        $vnp_Returnurl = env('VNP_RETURN_URL');

        $vnp_TxnRef = $request->order_id;
        $vnp_OrderInfo = "Thanh toan don hang " . $request->order_id;
        $vnp_OrderType = 'billpayment';
        $vnp_Amount = (int)$request->amount * 100;
        $vnp_Locale = 'vn';
        $vnp_IpAddr = $request->ip();

        $inputData = array(
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => $vnp_Returnurl,
            "vnp_TxnRef" => $vnp_TxnRef,
        );

        ksort($inputData);
        $query = "";
        $i = 0;
        $hashdata = "";

        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }

        $vnp_Url = $vnp_Url . "?" . $query;
        if (isset($vnp_HashSecret)) {
            $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
            $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
        }

        try {
            $pusher = new Pusher(
                env('PUSHER_APP_KEY'),
                env('PUSHER_APP_SECRET'),
                env('PUSHER_APP_ID'),
                [
                    'cluster' => env('PUSHER_APP_CLUSTER'),
                    'useTLS' => true
                ]
            );

            $pusher->trigger('pos-channel', 'payment.vnpay', [
                'payment_url' => $vnp_Url,
                'amount' => $request->amount,
                'qr_text' => "VNPay"
            ]);

            Log::info('Da ban link VNPay sang Pusher: ' . $vnp_Url);
        } catch (\Exception $e) {
            Log::error('Loi Pusher: ' . $e->getMessage());
        }

        return response()->json([
            'payment_url' => $vnp_Url
        ]);
    }

    public function vnpayReturn(Request $request)
    {
        $vnp_SecureHash = $request->vnp_SecureHash;
        $inputData = array();
        foreach ($request->all() as $key => $value) {
            if (substr($key, 0, 4) == "vnp_") {
                $inputData[$key] = $value;
            }
        }
        unset($inputData['vnp_SecureHash']);
        ksort($inputData);
        $i = 0;
        $hashData = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }
        $secureHash = hash_hmac('sha512', $hashData, env('VNP_HASH_SECRET'));

        if ($secureHash == $vnp_SecureHash) {
            if ($request->vnp_ResponseCode == '00') {
                // --- THANH TOÁN THÀNH CÔNG ---
                try {
                    $pusher = new Pusher(
                        env('PUSHER_APP_KEY'),
                        env('PUSHER_APP_SECRET'),
                        env('PUSHER_APP_ID'),
                        ['cluster' => env('PUSHER_APP_CLUSTER'), 'useTLS' => true]
                    );

                    $pusher->trigger('pos-channel', 'order.payment.completed', [
                        'message' => 'Thanh toán VNPay thành công!',
                        'amount' => $request->vnp_Amount / 100,
                        'invoice_code' => $request->vnp_TxnRef
                    ]);

                    Log::info("VNPay Success Pusher Sent: " . $request->vnp_TxnRef);
                } catch (\Exception $e) {
                    Log::error('Pusher Error Return: ' . $e->getMessage());
                }

                return redirect()->to('http://localhost:8081/?role=customer');
            } else {
                // --- GIAO DỊCH LỖI HOẶC HỦY ---
                try {
                    $pusher = new Pusher(
                        env('PUSHER_APP_KEY'),
                        env('PUSHER_APP_SECRET'),
                        env('PUSHER_APP_ID'),
                        ['cluster' => env('PUSHER_APP_CLUSTER'), 'useTLS' => true]
                    );

                    // Gửi sự kiện lỗi tới client
                    $pusher->trigger('pos-channel', 'payment.failed', [
                        'message' => 'Giao dịch đã bị hủy hoặc thất bại!',
                        'code' => $request->vnp_ResponseCode
                    ]);
                } catch (\Exception $e) {
                    Log::error('Pusher Error Failed: ' . $e->getMessage());
                }

                // Redirect về frontend với tham số báo lỗi
                // Đảm bảo URL này đúng với URL frontend của bạn
                return redirect()->to('http://localhost:8081/?role=customer&status=failed');
            }
        } else {
            return response()->json(['message' => 'Sai chữ ký'], 400);
        }
    }
}
