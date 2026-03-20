@extends('admin.layout')

@section('content')
<div class="container-fluid">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary mb-3">
        <i class="fas fa-arrow-left"></i> Quay lại danh sách
    </a>

    <div class="row">
        {{-- CỘT TRÁI: THÔNG TIN CHUNG --}}
        <div class="col-md-4">
            <div class="card shadow border-0 mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Thông tin đơn hàng</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Mã hóa đơn</label>
                        <div class="fw-bold fs-5">{{ $order->invoice_code }}</div>
                    </div>

                    {{-- HIỂN THỊ BÀN --}}
                    <div class="mb-3 p-2 bg-light rounded border">
                        <label class="text-muted small mb-1">Vị trí / Bàn:</label>
                        <div class="fw-bold text-primary fs-5">
                            @if($order->table)
                            <i class="fas fa-chair me-2"></i> {{ $order->table->name }}
                            @else
                            <i class="fas fa-walking me-2"></i> Khách mang về
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Thời gian tạo</label>
                        <div>{{ $order->created_at->format('d/m/Y - H:i:s') }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Khách hàng</label>
                        <div>
                            @if($order->customer)
                            <span class="fw-bold">{{ $order->customer->name }}</span> <br>
                            <span class="text-muted">{{ $order->customer->phone }}</span>
                            @else
                            <span class="text-muted fst-italic">Khách vãng lai</span>
                            @endif
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Phương thức thanh toán</label>
                        <div>
                            @if($order->payment_method == 'cash')
                            <span class="badge bg-success">💵 Tiền mặt</span>
                            @elseif($order->payment_method == 'transfer')
                            <span class="badge bg-primary">💳 Chuyển khoản</span>
                            @elseif($order->payment_method == 'vnpay')
                            <span class="badge bg-info text-dark">🏧 VNPay</span>
                            @else
                            <span class="badge bg-secondary">{{ $order->payment_method }}</span>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                        @csrf
                        <label class="form-label fw-bold">Cập nhật trạng thái:</label>
                        <select name="status" class="form-select mb-3">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>⏳ Chờ xử lý</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>✅ Đã hoàn thành</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>❌ Hủy đơn</option>
                        </select>
                        <button type="submit" class="btn btn-primary w-100">Lưu thay đổi</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- CỘT PHẢI: CHI TIẾT MÓN ĂN --}}
        <div class="col-md-8">
            <div class="card shadow border-0">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-utensils"></i> Chi tiết món ăn</h5>
                    <span class="badge bg-warning text-dark">{{ $order->details->count() }} món</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Món ăn</th>
                                    <th class="text-center">Đơn giá</th>
                                    <th class="text-center">SL</th>
                                    <th class="text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->details as $index => $detail)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($detail->product)
                                            <img src="{{ asset('storage/' . $detail->product->image) }}"
                                                class="rounded me-3 border"
                                                width="50" height="50"
                                                style="object-fit: cover;">
                                            <div>
                                                <div class="fw-bold">
                                                    {{ $detail->product->name }}
                                                    @if($detail->size)
                                                    <span class="badge bg-info text-dark ms-1">Size {{ $detail->size }}</span>
                                                    @endif
                                                </div>
                                                @php
                                                $toppings = json_decode($detail->toppings, true);
                                                @endphp
                                                @if(!empty($toppings) && is_array($toppings))
                                                <div class="text-muted small fst-italic mt-1">
                                                    <i class="fas fa-plus-circle text-warning"></i>
                                                    {{ collect($toppings)->pluck('name')->join(', ') }}
                                                </div>
                                                @endif
                                            </div>
                                            @else
                                            <span class="text-danger fst-italic">Món đã bị xóa</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center">{{ number_format($detail->price) }}đ</td>
                                    <td class="text-center fw-bold">x{{ $detail->quantity }}</td>
                                    <td class="text-end fw-bold">{{ number_format($detail->price * $detail->quantity) }}đ</td>
                                </tr>
                                @endforeach
                            </tbody>

                            {{-- FOOTER HIỂN THỊ TỔNG TIỀN VÀ GIẢM GIÁ --}}
                            <tfoot class="table-light">
                                @php
                                // Tính lại tổng tiền gốc để hiển thị Tạm tính
                                $subTotal = 0;
                                foreach($order->details as $d) {
                                $subTotal += ($d->price * $d->quantity);
                                }

                                // Tính toán lại các khoản giảm giá (Vì DB chỉ lưu tổng discount)
                                // Đây là cách hiển thị ước lượng nếu DB không có cột tách biệt
                                // Nếu có cột points_used, ta có thể tính chính xác hơn
                                $totalDiscount = $order->discount_amount;
                                @endphp

                                {{-- DÒNG 1: TẠM TÍNH --}}
                                <tr>
                                    <td colspan="4" class="text-end text-muted fw-bold">Tạm tính:</td>
                                    <td class="text-end fw-bold">{{ number_format($subTotal) }}đ</td>
                                </tr>

                                {{-- DÒNG 2: GIẢM GIÁ TỔNG HỢP --}}
                                @if($totalDiscount > 0)
                                <tr>
                                    <td colspan="4" class="text-end text-success fw-bold">
                                        <i class="fas fa-tags me-1"></i> Tổng giảm giá

                                        {{-- Hiển thị chi tiết nguồn giảm (nếu có thông tin) --}}
                                        @if($order->coupon_code)
                                        <span class="badge bg-success text-white ms-1 small">Mã: {{ $order->coupon_code }}</span>
                                        @endif

                                        {{-- Logic hiển thị điểm: Nếu có khách hàng và số tiền giảm > 0 mà không có coupon (hoặc giảm nhiều hơn coupon) --}}
                                        @if($order->customer_id)
                                        <span class="badge bg-warning text-dark ms-1 small">Điểm tích lũy</span>
                                        @endif
                                        :
                                    </td>
                                    <td class="text-end fw-bold text-success">-{{ number_format($totalDiscount) }}đ</td>
                                </tr>
                                @endif

                                {{-- DÒNG 3: TỔNG THANH TOÁN --}}
                                <tr class="bg-primary bg-opacity-10">
                                    <td colspan="4" class="text-end text-uppercase fw-bold text-primary pt-3">TỔNG THANH TOÁN</td>
                                    <td class="text-end fw-bold text-primary fs-4 pt-3">{{ number_format($order->total_amount) }}đ</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection