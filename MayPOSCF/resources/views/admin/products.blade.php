@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📋 Quản lý Thực đơn</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fas fa-plus"></i> Thêm món mới
    </button>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Hình ảnh</th>
                        <th>Tên món</th>
                        <th>Danh mục</th>
                        <th>Giá gốc</th>
                        <th class="text-center">Cấu hình Size</th>
                        <th class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                            @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" width="60" height="60" class="rounded" style="object-fit: cover;">
                            @else
                            <span class="badge bg-secondary">No Image</span>
                            @endif
                        </td>
                        <td class="fw-bold">{{ $product->name }}</td>

                        <td>
                            @if($product->category)
                            <span class="badge bg-info text-dark">{{ $product->category->name }}</span>
                            @else
                            <span class="badge bg-secondary">--</span>
                            @endif
                        </td>

                        <td class="fw-bold text-success">{{ number_format($product->price) }}đ</td>

                        {{-- CỘT QUẢN LÝ SIZE (SỬA LẠI: CHUYỂN TRANG) --}}
                        <td class="text-center">
                            <a href="{{ route('admin.products.sizes', $product->id) }}" class="btn btn-sm btn-info text-white">
                                <i class="fas fa-ruler-combined me-1"></i> Cấu hình ({{ $product->sizes->count() }})
                            </a>
                        </td>

                        <td class="text-center">
                            <button class="btn btn-sm btn-warning me-1"
                                data-bs-toggle="modal"
                                data-bs-target="#editModal"
                                data-id="{{ $product->id }}"
                                data-name="{{ $product->name }}"
                                data-price="{{ $product->price }}"
                                data-category-id="{{ $product->category_id }}"
                                data-image="{{ asset('storage/' . $product->image) }}"
                                onclick="openEditModal(this)">
                                <i class="fas fa-edit"></i>
                            </button>

                            <a href="{{ route('admin.products.delete', $product->id) }}"
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Bạn chắc chắn muốn xóa món {{ $product->name }}?')">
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
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Thêm món mới</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Tên món</label>
                    <input type="text" name="name" class="form-control" required placeholder="VD: Cà phê muối">
                </div>

                <div class="mb-3">
                    <label class="form-label">Danh mục</label>
                    <select name="category_id" class="form-select">
                        <option value="">-- Chọn danh mục --</option>
                        @foreach(\App\Models\Category::all() as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Giá gốc (Size S)</label>
                    <input type="number" name="price" class="form-control" required placeholder="VD: 25000">
                </div>
                <div class="mb-3">
                    <label class="form-label">Hình ảnh</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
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
        <form action="{{ route('admin.products.update') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Cập nhật món ăn</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="edit_id">

                <div class="mb-3">
                    <label class="form-label">Tên món</label>
                    <input type="text" name="name" id="edit_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Danh mục</label>
                    <select name="category_id" id="edit_category_id" class="form-select">
                        <option value="">-- Chọn danh mục --</option>
                        @foreach(\App\Models\Category::all() as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Giá gốc</label>
                    <input type="number" name="price" id="edit_price" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Hình ảnh hiện tại</label>
                    <div class="mb-2">
                        <img id="preview_image" src="" width="100" class="rounded border">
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
    // Xử lý Modal Sửa
    function openEditModal(el) {
        var id = el.getAttribute('data-id');
        var name = el.getAttribute('data-name');
        var price = el.getAttribute('data-price');
        var imageSrc = el.getAttribute('data-image');
        var categoryId = el.getAttribute('data-category-id');

        document.getElementById('edit_id').value = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_price').value = price;
        document.getElementById('preview_image').src = imageSrc;
        document.getElementById('edit_category_id').value = categoryId;
    }
</script>
@endsection