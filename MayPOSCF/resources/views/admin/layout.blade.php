<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin POS Cà Phê</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #343a40;
            color: white;
            display: flex;
            flex-direction: column;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
        }

        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            padding: 12px 15px;
            display: flex;
            align-items: center;
            border-radius: 5px;
            margin-bottom: 5px;
            transition: all 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #495057;
            color: #fff;
            transform: translateX(5px);
        }

        .sidebar i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }

        .user-panel {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid #495057;
        }

        .badge-counter {
            font-size: 0.75rem;
            background-color: #dc3545;
            color: white;
            padding: 2px 6px;
            border-radius: 10px;
            margin-left: auto;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 sidebar p-3 fixed-top" style="height: 100vh; overflow-y: auto;">
                <h4 class="text-center mb-4 pt-2 text-warning fw-bold">
                    <i class="fas fa-mug-hot"></i> MayPOS
                </h4>

                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i> Tổng quan
                </a>

                <div class="text-uppercase small text-muted mt-3 mb-1 ps-2">Quản lý Cửa Hàng</div>

                <a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}">
                    <i class="fas fa-coffee"></i> Menu / Sản phẩm
                </a>
                <a href="{{ route('admin.toppings') }}" class="{{ request()->routeIs('admin.toppings*') ? 'active' : '' }}">
                    <i class="fas fa-cookie-bite"></i> Topping
                </a>
                <a href="{{ route('admin.categories') }}" class="{{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
                    <i class="fas fa-layer-group"></i> Danh mục
                </a>
                <a href="{{ route('admin.tables') }}" class="{{ request()->routeIs('admin.tables*') ? 'active' : '' }}">
                    <i class="fas fa-chair"></i> Quản lý Bàn
                </a>

                <div class="text-uppercase small text-muted mt-3 mb-1 ps-2">Bán Hàng</div>

                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="fas fa-receipt"></i> Đơn hàng
                </a>

                <a href="{{ route('admin.coupons') }}" class="{{ request()->routeIs('admin.coupons*') ? 'active' : '' }}">
                    <i class="fas fa-ticket-alt"></i> Mã Giảm Giá
                </a>

                <a href="{{ route('admin.promotions') }}" class="{{ request()->routeIs('admin.promotions*') ? 'active' : '' }}">
                    <i class="fas fa-ticket-alt"></i> Khuyến mãi
                </a>

                <a href="{{ route('admin.customers') }}" class="{{ request()->routeIs('admin.customers*') ? 'active' : '' }}">
                    <i class="fas fa-gem"></i> Khách Hàng
                </a>

                <div class="text-uppercase small text-muted mt-3 mb-1 ps-2">Nhân Sự</div>

                <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Nhân viên
                </a>

                <a href="{{ route('admin.attendance.pending') }}" class="{{ request()->routeIs('admin.attendance.pending') ? 'active bg-warning text-dark' : '' }}">
                    <i class="fas fa-user-check"></i> Duyệt Ca
                    <?php
                    // Đếm số lượng đơn pending để hiện badge thông báo
                    try {
                        $pendingCount = \App\Models\WorkSchedule::where('status', 'pending')->count();
                    } catch (\Exception $e) {
                        $pendingCount = 0;
                    }
                    ?>
                    @if($pendingCount > 0)
                    <span class="badge-counter">{{ $pendingCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.attendance.schedule') }}" class="{{ request()->routeIs('admin.attendance.schedule') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt"></i> Lịch Làm Việc
                </a>
                <a href="{{ route('admin.attendance.report') }}" class="{{ request()->routeIs('admin.attendance.report') ? 'active' : '' }}">
                    <i class="fas fa-file-invoice-dollar"></i> Báo Cáo Lương
                </a>

                <div class="user-panel mt-auto pb-3">
                    <div class="d-flex align-items-center mb-3 px-2">
                        <div class="bg-primary rounded-circle d-flex justify-content-center align-items-center text-white fw-bold me-2" style="width: 35px; height: 35px;">
                            {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                        </div>
                        <div style="line-height: 1.2;">
                            <small class="d-block text-white fw-bold">{{ Auth::user()->name ?? 'Admin' }}</small>
                            <small class="text-muted" style="font-size: 11px;">{{ Auth::user()->role ?? 'Quản trị viên' }}</small>
                        </div>
                    </div>

                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-light w-100 btn-sm">
                            <i class="fas fa-sign-out-alt me-1"></i> Đăng xuất
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-md-10 offset-md-2 p-4">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>