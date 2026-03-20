@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>🎟 Quản lý Mã Giảm Giá</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fas fa-plus"></i> Tạo mã mới
    </button>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Mã Code</th>
                        <th class="text-center">% Giảm</th>
                        <th class="text-center">Số lượng</th>
                        <th>Hạn sử dụng</th>
                        <th>Áp dụng cho</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($coupons as $coupon)
                    <tr>
                        <td class="fw-bold text-primary">{{ $coupon->code }}</td>
                        <td class="text-center fw-bold text-danger">-{{ $coupon->percent }}%</td>
                        <td class="text-center">{{ $coupon->quantity }}</td>
                        <td>{{ $coupon->expires_at->format('d/m/Y') }}</td>
                        <td>
                            @if($coupon->products->count() > 0)
                                <span class="badge bg-info text-dark" title="{{ $coupon->products->pluck('name')->join(', ') }}">
                                    {{ $coupon->products->count() }} món cụ thể
                                </span>
                            @else
                                <span class="badge bg-success">Tất cả món</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if(\Carbon\Carbon::now()->gt($coupon->expires_at))
                                <span class="badge bg-secondary">Đã hết hạn</span>
                            @elseif($coupon->quantity <= 0)
                                <span class="badge bg-warning text-dark">Hết lượt</span>
                            @else
                                <span class="badge bg-success">Đang chạy</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning me-2" 
                                data-bs-toggle="modal" 
                                data-bs-target="#editModal"
                                data-id="{{ $coupon->id }}"
                                data-code="{{ $coupon->code }}"
                                data-percent="{{ $coupon->percent }}"
                                data-quantity="{{ $coupon->quantity }}"
                                data-expires="{{ $coupon->expires_at->format('Y-m-d') }}"
                                {{-- Lấy danh sách ID các món đã chọn để JS xử lý --}}
                                data-products="{{ json_encode($coupon->products->pluck('id')->toArray()) }}"
                                onclick="openEditModal(this)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="{{ route('admin.coupons.delete', $coupon->id) }}" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Bạn chắc chắn muốn xóa mã này?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL THÊM MỚI --}}
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('admin.coupons.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Tạo Mã Giảm Giá Mới</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Mã Code (VD: SALE50)</label>
                        <input type="text" name="code" class="form-control text-uppercase" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Phần trăm giảm (%)</label>
                        <input type="number" name="percent" class="form-control" min="1" max="100" required placeholder="VD: 20">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Số lượng mã</label>
                        <input type="number" name="quantity" class="form-control" min="1" required value="100">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Hạn sử dụng</label>
                        <input type="date" name="expires_at" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-success">Áp dụng cho sản phẩm:</label>
                    <div class="alert alert-info py-2 small">
                        <i class="fas fa-info-circle"></i> Nếu không chọn món nào, mã sẽ áp dụng cho <b>TẤT CẢ</b> menu.
                    </div>
                    <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto; background: #f8f9fa;">
                        <div class="row">
                            @foreach($products as $p)
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="product_ids[]" value="{{ $p->id }}" id="prod_add_{{ $p->id }}">
                                    <label class="form-check-label" for="prod_add_{{ $p->id }}">
                                        {{ $p->name }} <span class="text-muted small">({{ number_format($p->price) }}đ)</span>
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-primary">Tạo mã</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL CẬP NHẬT --}}
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('admin.coupons.update') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Cập nhật Mã Giảm Giá</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Mã Code</label>
                        <input type="text" name="code" id="edit_code" class="form-control text-uppercase" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">% Giảm</label>
                        <input type="number" name="percent" id="edit_percent" class="form-control" min="1" max="100" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Số lượng còn lại</label>
                        <input type="number" name="quantity" id="edit_quantity" class="form-control" min="0" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Hạn sử dụng</label>
                        <input type="date" name="expires_at" id="edit_expires" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-success">Áp dụng cho sản phẩm:</label>
                    <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto; background: #f8f9fa;">
                        <div class="row">
                            @foreach($products as $p)
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input edit-product-check" type="checkbox" name="product_ids[]" value="{{ $p->id }}" id="prod_edit_{{ $p->id }}">
                                    <label class="form-check-label" for="prod_edit_{{ $p->id }}">
                                        {{ $p->name }}
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-warning">Cập nhật</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(el) {
        // 1. Fill thông tin cơ bản
        document.getElementById('edit_id').value = el.getAttribute('data-id');
        document.getElementById('edit_code').value = el.getAttribute('data-code');
        document.getElementById('edit_percent').value = el.getAttribute('data-percent');
        document.getElementById('edit_quantity').value = el.getAttribute('data-quantity');
        document.getElementById('edit_expires').value = el.getAttribute('data-expires');

        // 2. Xử lý checkbox các món đã chọn
        // Reset hết checkbox trước
        let checkboxes = document.querySelectorAll('.edit-product-check');
        checkboxes.forEach(cb => cb.checked = false);

        // Lấy mảng ID từ data attribute (JSON string)
        let selectedIds = JSON.parse(el.getAttribute('data-products'));

        // Tick vào các ô có ID trùng khớp
        selectedIds.forEach(id => {
            let checkbox = document.getElementById('prod_edit_' + id);
            if (checkbox) checkbox.checked = true;
        });
    }
</script>
@endsection