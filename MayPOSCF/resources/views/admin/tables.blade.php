@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>🪑 Quản lý Bàn</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus"></i> Thêm Bàn</button>
</div>

<div class="card shadow">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Tên Bàn</th>
                    <th>Trạng thái</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tables as $table)
                <tr>
                    <td>{{ $table->id }}</td>
                    <td class="fw-bold">{{ $table->name }}</td>
                    <td>
                        {{-- 👇 HIỂN THỊ TRẠNG THÁI ĐỘNG 👇 --}}
                        @if($table->status === 'occupied')
                        <span class="badge bg-danger">Đang có khách</span>
                        @else
                        <span class="badge bg-success">Trống</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning me-2" data-bs-toggle="modal" data-bs-target="#editModal" data-id="{{ $table->id }}" data-name="{{ $table->name }}" onclick="openEditModal(this)"><i class="fas fa-edit"></i></button>
                        <a href="{{ route('admin.tables.delete', $table->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Xóa bàn này?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <form action="{{ route('admin.tables.store') }}" method="POST" class="modal-content">@csrf<div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Thêm Bàn Mới</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Tên Bàn</label><input type="text" name="name" class="form-control" required placeholder="VD: Bàn 01"></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button><button type="submit" class="btn btn-primary">Lưu lại</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="editModal">
    <div class="modal-dialog">
        <form action="{{ route('admin.tables.update') }}" method="POST" class="modal-content">@csrf<div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Cập nhật Bàn</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body"><input type="hidden" name="id" id="edit_id">
                <div class="mb-3"><label class="form-label">Tên Bàn</label><input type="text" name="name" id="edit_name" class="form-control" required></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button><button type="submit" class="btn btn-warning">Cập nhật</button></div>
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