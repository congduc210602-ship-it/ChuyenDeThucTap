<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập quản trị | MayPOS</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            /* Ảnh nền Coffee Shop chất lượng cao */
            background: url('https://images.unsplash.com/photo-1554118811-1e0d58224f24?q=80&w=2047&auto=format&fit=crop') no-repeat center center/cover;
            position: relative;
        }

        /* Lớp phủ tối để làm nổi bật form */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6); /* Độ tối 60% */
            z-index: 0;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.95); /* Màu trắng đục */
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            position: relative;
            z-index: 1;
            padding: 40px 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: fadeInUp 0.8s ease;
        }

        .brand-logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .brand-logo h3 {
            font-weight: 700;
            color: #4e342e; /* Màu nâu cà phê */
            margin-bottom: 5px;
        }

        .brand-logo p {
            color: #888;
            font-size: 14px;
        }

        .form-floating > .form-control {
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            padding-left: 45px; /* Chừa chỗ cho icon */
        }

        .form-floating > .form-control:focus {
            border-color: #4e342e;
            box-shadow: 0 0 0 0.25rem rgba(78, 52, 46, 0.25);
        }

        .form-floating > label {
            padding-left: 45px;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #aaa;
            z-index: 4;
            font-size: 18px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #aaa;
            z-index: 4;
        }

        .btn-login {
            background: linear-gradient(135deg, #4e342e 0%, #8d6e63 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(78, 52, 46, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(78, 52, 46, 0.4);
            background: linear-gradient(135deg, #3e2723 0%, #6d4c41 100%);
        }

        .alert-custom {
            border-radius: 10px;
            font-size: 13px;
            border: none;
            background-color: #ffebee;
            color: #c62828;
        }

        /* Hiệu ứng xuất hiện */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="login-card">
        <div class="brand-logo">
            <div class="mb-2">
                <i class="fas fa-mug-hot fa-3x text-warning"></i>
            </div>
            <h3>MayPOS Admin</h3>
            <p>Đăng nhập để quản lý cửa hàng</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-custom mb-4 d-flex align-items-center">
                <i class="fas fa-exclamation-circle me-2"></i>
                <div>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf
            
            <div class="form-floating mb-3 position-relative">
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" name="email" class="form-control" id="floatingInput" placeholder="name@example.com" required>
                <label for="floatingInput">Địa chỉ Email</label>
            </div>

            <div class="form-floating mb-4 position-relative">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password" required>
                <label for="floatingPassword">Mật khẩu</label>
                <i class="fas fa-eye toggle-password" id="togglePassword"></i>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label text-muted small" for="remember">
                        Ghi nhớ đăng nhập
                    </label>
                </div>
                <a href="#" class="text-decoration-none small text-muted">Quên mật khẩu?</a>
            </div>

            <button type="submit" class="btn btn-primary w-100 btn-login">
                Đăng nhập
            </button>
        </form>

        <div class="text-center mt-4">
            <p class="small text-muted mb-0">&copy; {{ date('Y') }} MayPOS System.</p>
        </div>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#floatingPassword');

        togglePassword.addEventListener('click', function (e) {
            // Toggle type attribute
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            // Toggle eye icon
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>

</html>