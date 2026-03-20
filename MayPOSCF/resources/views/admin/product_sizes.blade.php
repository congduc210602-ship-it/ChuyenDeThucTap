@extends('admin.layout')

@section('content')
<div class="container">
    {{-- Header & Nút Quay lại --}}
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.products') }}" class="btn btn-outline-secondary me-3">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
        <div>
            <h3 class="mb-0">Cấu hình Kích thước (Size)</h3>
            <small class="text-muted">Thiết lập giá bán cho từng size của món ăn</small>
        </div>
    </div>

    <div class="row">
        {{-- CỘT TRÁI: THÔNG TIN MÓN --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5 class="text-primary fw-bold mb-3">Món đang chọn</h5>

                    @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded mb-3 shadow-sm" style="max-height: 200px; object-fit: cover;">
                    @else
                    <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" style="height: 200px;">
                        <span class="text-muted">Chưa có ảnh</span>
                    </div>
                    @endif

                    <h4>{{ $product->name }}</h4>
                    <p class="text-muted mb-2">
                        Danh mục:
                        <span class="badge bg-info text-dark">{{ $product->category ? $product->category->name : '--' }}</span>
                    </p>
                    <div class="alert alert-light border">
                        <strong>Giá gốc:</strong> {{ number_format($product->price) }}đ
                    </div>
                </div>
            </div>
        </div>

        {{-- CỘT PHẢI: BẢNG NHẬP SIZE --}}
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-success"><i class="fas fa-list-ul me-2"></i> Danh sách Size</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.products.sizes.update', $product->id) }}" method="POST">
                        @csrf

                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 40%">Tên Size (S, M, L...)</th>
                                    <th>Giá bán (VNĐ)</th>
                                    <th style="width: 50px" class="text-center">Xóa</th>
                                </tr>
                            </thead>
                            <tbody id="size_table_body">
                                @forelse ($product->sizes as $index => $size)
                                <tr>
                                    <td>
                                        <input type="text" name="sizes[{{ $index }}][name]" class="form-control" value="{{ $size->name }}" required placeholder="VD: Lớn">
                                    </td>
                                    <td>
                                        <input type="number" name="sizes[{{ $index }}][price]" class="form-control" value="{{ $size->price }}" required placeholder="VD: 35000">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                {{-- Nếu chưa có size nào, JS sẽ tự thêm 1 dòng trống --}}
                                @endforelse
                            </tbody>
                        </table>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-success btn-sm" onclick="addSizeRow()">
                                <i class="fas fa-plus-circle me-1"></i> Thêm dòng mới
                            </button>

                            <button type="submit" class="btn btn-primary px-4 fw-bold">
                                <i class="fas fa-save me-1"></i> LƯU CẤU HÌNH
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Nếu chưa có dòng nào thì thêm 1 dòng mặc định
    window.onload = function() {
        const tbody = document.getElementById('size_table_body');
        if (tbody.children.length === 0) {
            addSizeRow('S', '');
        }
    }

    function addSizeRow(name = '', price = '') {
        const tbody = document.getElementById('size_table_body');
        const index = Date.now(); // Tạo index ngẫu nhiên để không trùng name

        const row = `
            <tr>
                <td>
                    <input type="text" name="sizes[${index}][name]" class="form-control" value="${name}" placeholder="VD: S, M, L" required>
                </td>
                <td>
                    <input type="number" name="sizes[${index}][price]" class="form-control" value="${price}" placeholder="VD: 30000" required>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">
                        <i class="fas fa-times"></i>
                    </button>
                </td>
            </tr>
        `;
        tbody.insertAdjacentHTML('beforeend', row);
    }

    function removeRow(btn) {
        btn.closest('tr').remove();
    }
</script>
@endsection