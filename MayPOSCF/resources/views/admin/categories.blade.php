@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📂 Quản lý Danh mục</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fas fa-plus"></i> Thêm danh mục
    </button>
</div>

<div class="card shadow">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Hình ảnh</th>
                    <th>Tên danh mục</th>
                    <th class="text-center">Số lượng món</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $cat)
                <tr>
                    <td>{{ $cat->id }}</td>
                    <td>
                        @if($cat->image)
                            <img src="{{ asset('storage/' . $cat->image) }}" width="50" height="50" class="rounded border" style="object-fit: cover;">
                        @else
                            <span class="text-muted small">Không có ảnh</span>
                        @endif
                    </td>
                    <td class="fw-bold">{{ $cat->name }}</td>
                    <td class="text-center">
                        <span class="badge bg-info text-dark">{{ $cat->products()->count() }} món</span>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning me-2" 
                            data-bs-toggle="modal" 
                            data-bs-target="#editModal"
                            data-id="{{ $cat->id }}"
                            data-name="{{ $cat->name }}"
                            onclick="openEditModal(this)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="{{ route('admin.categories.delete', $cat->id) }}" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Xóa danh mục này sẽ làm các món thuộc về nó mất danh mục. Bạn chắc chắn chứ?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Thêm danh mục</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Tên danh mục</label>
                    <input type="text" name="name" class="form-control" required placeholder="VD: Trà sữa">
                </div>
                <div class="mb-3">
                    <label class="form-label">Hình ảnh (Tùy chọn)</label>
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
        <form action="{{ route('admin.categories.update') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Cập nhật danh mục</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="edit_id">
                <div class="mb-3">
                    <label class="form-label">Tên danh mục</label>
                    <input type="text" name="name" id="edit_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Thay đổi ảnh</label>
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
    }
</script>
@endsection