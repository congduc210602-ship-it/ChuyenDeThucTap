@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📦 Quản lý Đơn hàng</h2>
</div>

<div class="card shadow border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Mã HĐ</th>
                        <th>Ngày tạo</th>
                        <th>Bàn</th> {{-- CỘT MỚI --}}
                        <th>Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td class="fw-bold text-primary">{{ $order->invoice_code }}</td>
                        <td>
                            {{ $order->created_at->format('H:i') }}<br>
                            <small class="text-muted">{{ $order->created_at->format('d/m/Y') }}</small>
                        </td>
                        
                        {{-- HIỂN THỊ BÀN --}}
                        <td>
                            @if($order->table)
                                <span class="badge bg-info text-dark" style="font-size: 0.9em;">
                                    <i class="fas fa-chair"></i> {{ $order->table->name }}
                                </span>
                            @else
                                <span class="badge bg-secondary">Mang về</span>
                            @endif
                        </td>

                        <td>
                            @if($order->customer)
                                <div class="fw-bold">{{ $order->customer->name }}</div>
                                <small class="text-muted">{{ $order->customer->phone }}</small>
                            @else
                                <i class="fas fa-user-circle text-secondary"></i> <span class="text-muted">Khách vãng lai</span>
                            @endif
                        </td>

                        <td class="fw-bold text-danger">{{ number_format($order->total_amount) }}đ</td>
                        <td>
                            @if($order->status == 'completed')
                            <span class="badge bg-success"><i class="fas fa-check-circle"></i> Hoàn thành</span>
                            @elseif($order->status == 'pending')
                            <span class="badge bg-warning text-dark"><i class="fas fa-clock"></i> Chờ xử lý</span>
                            @elseif($order->status == 'cancelled')
                            <span class="badge bg-danger"><i class="fas fa-times-circle"></i> Đã hủy</span>
                            @else
                            <span class="badge bg-secondary">{{ $order->status }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i> Xem
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection