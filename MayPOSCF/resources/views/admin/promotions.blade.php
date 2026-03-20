@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>🔥 Quản lý Chương Trình Khuyến Mãi</h2>
    <button class="btn btn-primary" onclick="openAddModal()">
        <i class="fas fa-plus"></i> Thêm chương trình mới
    </button>
</div>

{{-- BẢNG DANH SÁCH --}}
<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Tên chương trình</th>
                        <th class="text-center">% Giảm</th>
                        <th>Thời gian áp dụng</th>
                        <th>Sản phẩm áp dụng</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($promotions as $promo)
                    <tr>
                        <td class="fw-bold text-primary">{{ $promo->name }}</td>
                        <td class="text-center fw-bold text-danger">-{{ $promo->percent }}%</td>
                        <td>
                            <div class="small text-muted">Bắt đầu: <span class="text-dark">{{ \Carbon\Carbon::parse($promo->start_date)->format('H:i - d/m/Y') }}</span></div>
                            <div class="small text-muted">Kết thúc: <span class="text-dark">{{ \Carbon\Carbon::parse($promo->end_date)->format('H:i - d/m/Y') }}</span></div>
                        </td>
                        <td>
                            @if($promo->products->count() > 0)
                            <span class="badge bg-info text-dark" title="{{ $promo->products->pluck('name')->join(', ') }}">
                                {{ $promo->products->count() }} món cụ thể
                            </span>
                            @else
                            <span class="badge bg-secondary">Không chọn món (Tắt)</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @php
                            $now = \Carbon\Carbon::now();
                            $start = \Carbon\Carbon::parse($promo->start_date);
                            $end = \Carbon\Carbon::parse($promo->end_date);
                            @endphp

                            @if(!$promo->is_active)
                            <span class="badge bg-secondary">Đang tắt</span>
                            @elseif($now->lt($start))
                            <span class="badge bg-warning text-dark">Sắp chạy</span>
                            @elseif($now->gt($end))
                            <span class="badge bg-danger">Đã kết thúc</span>
                            @else
                            <span class="badge bg-success">Đang diễn ra</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning me-2"
                                data-id="{{ $promo->id }}"
                                data-name="{{ $promo->name }}"
                                data-percent="{{ $promo->percent }}"
                                {{-- Format ngày giờ chuẩn ISO để Javascript đọc được vào input datetime-local --}}
                                data-start="{{ \Carbon\Carbon::parse($promo->start_date)->format('Y-m-d\TH:i') }}"
                                data-end="{{ \Carbon\Carbon::parse($promo->end_date)->format('Y-m-d\TH:i') }}"
                                {{-- Lấy mảng ID sản phẩm để JS tự tick vào checkbox --}}
                                data-products="{{ json_encode($promo->products->pluck('id')->toArray()) }}"
                                onclick="openEditModal(this)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="{{ route('admin.promotions.delete', $promo->id) }}"
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Bạn chắc chắn muốn xóa chương trình này? Các món ăn sẽ trở về giá gốc.')">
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

{{-- MODAL CHUNG (Dùng chung cho cả Thêm và Sửa để gọn code) --}}
<div class="modal fade" id="promoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="promoForm" action="{{ route('admin.promotions.store') }}" method="POST" class="modal-content">
            @csrf
            {{-- Input ẩn chứa ID (dùng khi sửa) --}}
            <input type="hidden" name="id" id="modal_id">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalTitle">Thêm Chương Trình Mới</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tên chương trình</label>
                        <input type="text" name="name" id="modal_name" class="form-control" placeholder="VD: Khai trương, Giờ vàng..." required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">% Giảm giá</label>
                        <input type="number" name="percent" id="modal_percent" class="form-control" min="1" max="100" placeholder="VD: 20" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Ngày bắt đầu</label>
                        <input type="datetime-local" name="start_date" id="modal_start" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Ngày kết thúc</label>
                        <input type="datetime-local" name="end_date" id="modal_end" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-success">Chọn món áp dụng:</label>
                    <div class="alert alert-info py-1 small">
                        <i class="fas fa-info-circle"></i> Chỉ những món được tích chọn bên dưới mới được giảm giá tự động trên App.
                    </div>

                    {{-- Khung cuộn danh sách món ăn --}}
                    <div class="border rounded p-3" style="max-height: 250px; overflow-y: auto; background: #f8f9fa;">
                        <div class="row">
                            @foreach($products as $p)
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input product-check" type="checkbox" name="product_ids[]" value="{{ $p->id }}" id="prod_{{ $p->id }}">
                                    <label class="form-check-label" for="prod_{{ $p->id }}">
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
                <button type="submit" class="btn btn-danger">Lưu chương trình</button>
            </div>
        </form>
    </div>
</div>

<script>
    var myModal;
    // Khởi tạo Modal khi trang load xong
    document.addEventListener("DOMContentLoaded", function() {
        myModal = new bootstrap.Modal(document.getElementById('promoModal'));
    });

    // Hàm mở Modal để THÊM MỚI
    function openAddModal() {
        // 1. Đặt action cho form là route store
        document.getElementById('promoForm').action = "{{ route('admin.promotions.store') }}";
        // 2. Đổi tiêu đề
        document.getElementById('modalTitle').innerText = "Thêm Chương Trình Mới";
        // 3. Xóa ID ẩn
        document.getElementById('modal_id').value = "";
        // 4. Reset form về trống
        document.getElementById('promoForm').reset();

        // 5. Bỏ chọn tất cả checkbox món ăn
        document.querySelectorAll('.product-check').forEach(cb => cb.checked = false);

        myModal.show();
    }

    // Hàm mở Modal để SỬA (CẬP NHẬT)
    function openEditModal(el) {
        // 1. Đặt action cho form là route update
        document.getElementById('promoForm').action = "{{ route('admin.promotions.update') }}";
        // 2. Đổi tiêu đề
        document.getElementById('modalTitle').innerText = "Cập Nhật Chương Trình";

        // 3. Đổ dữ liệu từ nút bấm vào ô input
        document.getElementById('modal_id').value = el.getAttribute('data-id');
        document.getElementById('modal_name').value = el.getAttribute('data-name');
        document.getElementById('modal_percent').value = el.getAttribute('data-percent');
        document.getElementById('modal_start').value = el.getAttribute('data-start');
        document.getElementById('modal_end').value = el.getAttribute('data-end');

        // 4. Xử lý checkbox các món đã chọn
        // Reset hết trước
        let checkboxes = document.querySelectorAll('.product-check');
        checkboxes.forEach(cb => cb.checked = false);

        // Lấy danh sách ID từ data attribute (đã encode JSON ở blade)
        let selectedIds = JSON.parse(el.getAttribute('data-products'));

        // Tick vào các ô tương ứng
        selectedIds.forEach(id => {
            let checkbox = document.getElementById('prod_' + id);
            if (checkbox) checkbox.checked = true;
        });

        myModal.show();
    }
</script>
@endsection