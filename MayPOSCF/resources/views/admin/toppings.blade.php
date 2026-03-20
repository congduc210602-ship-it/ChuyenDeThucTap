@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>🍒 Quản lý Topping</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fas fa-plus"></i> Thêm Topping
    </button>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Hình ảnh</th> {{-- CỘT MỚI --}}
                        <th>Tên Topping</th>
                        <th>Giá thêm (VNĐ)</th>
                        <th class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($toppings as $topping)
                    <tr>
                        <td>{{ $topping->id }}</td>
                        <td>
                            @if($topping->image)
                            <img src="{{ asset('storage/' . $topping->image) }}" width="50" height="50" class="rounded-circle border" style="object-fit: cover;">
                            @else
                            <span class="badge bg-secondary">No Image</span>
                            @endif
                        </td>
                        <td class="fw-bold">{{ $topping->name }}</td>
                        <td class="text-success fw-bold">+{{ number_format($topping->price) }}đ</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning me-2"
                                data-bs-toggle="modal"
                                data-bs-target="#editModal"
                                data-id="{{ $topping->id }}"
                                data-name="{{ $topping->name }}"
                                data-price="{{ $topping->price }}"
                                data-image="{{ asset('storage/' . $topping->image) }}" {{-- Thêm data ảnh --}}
                                onclick="openEditModal(this)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="{{ route('admin.toppings.delete', $topping->id) }}"
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Xóa topping {{ $topping->name }}?')">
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

<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.toppings.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Thêm Topping Mới</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Tên Topping</label>
                    <input type="text" name="name" class="form-control" required placeholder="VD: Trân châu trắng">
                </div>
                <div class="mb-3">
                    <label class="form-label">Giá tiền thêm</label>
                    <input type="number" name="price" class="form-control" required placeholder="VD: 5000">
                </div>
                {{-- Ô Chọn Ảnh --}}
                <div class="mb-3">
                    <label class="form-label">Hình ảnh</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-primary">Lưu lại</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.toppings.update') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Cập nhật Topping</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="edit_id">
                <div class="mb-3">
                    <label class="form-label">Tên Topping</label>
                    <input type="text" name="name" id="edit_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Giá tiền thêm</label>
                    <input type="number" name="price" id="edit_price" class="form-control" required>
                </div>
                {{-- Ô Chọn Ảnh Cập Nhật --}}
                <div class="mb-3">
                    <label class="form-label">Hình ảnh hiện tại</label>
                    <div class="mb-2">
                        <img id="preview_image" src="" width="80" class="rounded border">
                    </div>
                    <label class="form-label">Chọn ảnh mới (Nếu muốn thay đổi)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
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
        document.getElementById('edit_id').value = el.getAttribute('data-id');
        document.getElementById('edit_name').value = el.getAttribute('data-name');
        document.getElementById('edit_price').value = el.getAttribute('data-price');
        document.getElementById('preview_image').src = el.getAttribute('data-image'); // Hiện ảnh cũ
    }
</script>
@endsection