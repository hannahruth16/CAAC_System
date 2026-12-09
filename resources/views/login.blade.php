
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'CAAC Management System')</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        :root {
            --caac-green: #06452B;
            --caac-dark: #03351F;
            --caac-leaf: #145C38;
            --caac-gold: #D5A52C;
            --caac-cream: #F7F3E5;
            --caac-muted: #738276;
        }

        body {
            background: var(--caac-cream);
            font-family: Arial, sans-serif;
            color: #253C2B;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .login-card {
            width: 100%;
            max-width: 460px;
            background: white;
            border: 1px solid #e9e4d5;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(6, 69, 43, 0.12);
        }

        .login-header {
            background: var(--caac-green);
            color: white;
            text-align: center;
            padding: 35px 25px 30px;
            border-bottom: 5px solid var(--caac-gold);
        }

        .brand-icon {
            width: 75px;
            height: 75px;
            border: 2px solid var(--caac-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: var(--caac-gold);
            font-size: 35px;
        }

        .login-header h2 {
            font-size: 32px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 2px;
        }

        .login-header .brand-name {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            color: #E6C66B;
            text-transform: uppercase;
        }

        .login-header .tagline {
            font-size: 12px;
            color: #E4EBDD;
            margin-top: 12px;
            letter-spacing: 1px;
        }

        .login-body {
            padding: 35px;
        }

        .welcome-title {
            color: var(--caac-green);
            font-weight: 700;
        }

        .welcome-text {
            color: var(--caac-muted);
            font-size: 14px;
        }

        .form-label {
            font-weight: 600;
            color: var(--caac-green);
            font-size: 14px;
        }

        .input-group-text {
            background: #F7F9F4;
            color: var(--caac-leaf);
            border-color: #DDE5DA;
        }

        .form-control {
            padding: 12px;
            border-color: #DDE5DA;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: var(--caac-leaf);
            box-shadow: 0 0 0 0.2rem rgba(6, 69, 43, 0.12);
        }

        .btn-caac {
            background: var(--caac-green);
            color: white;
            border: 1px solid var(--caac-green);
            padding: 12px;
            font-weight: 600;
            border-radius: 7px;
            transition: 0.2s;
        }

        .btn-caac:hover {
            background: var(--caac-dark);
            color: var(--caac-gold);
            border-color: var(--caac-gold);
        }

        .btn-register {
            background: white;
            color: var(--caac-green);
            border: 1px solid var(--caac-gold);
            padding: 12px;
            font-weight: 600;
            border-radius: 7px;
        }

        .btn-register:hover {
            background: var(--caac-cream);
            color: var(--caac-dark);
        }

        .form-check-input:checked {
            background-color: var(--caac-green);
            border-color: var(--caac-green);
        }

        .password-wrapper {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--caac-muted);
            cursor: pointer;
            z-index: 5;
        }

        .password-wrapper input {
            padding-right: 40px;
        }

        .login-footer {
            background: #F7F9F4;
            border-top: 1px solid #E5E8DD;
            padding: 18px;
            text-align: center;
            color: var(--caac-muted);
            font-size: 12px;
        }

        .gold-divider {
            width: 60px;
            height: 3px;
            background: var(--caac-gold);
            margin: 12px auto;
        }

        @media (max-width: 480px) {
            .login-body {
                padding: 25px 22px;
            }

            .login-header h2 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-card">

        {{-- CAAC Branding --}}
        <div class="login-header">

            <div class="brand-icon">
                <i class="bi bi-tree-fill"></i>
            </div>

            <h2>CAAC</h2>

            <div class="brand-name">
                Cavaliers Agarwood Agriculture Cooperative
            </div>

            <div class="gold-divider"></div>

            <p class="tagline mb-0">
                PEOPLE • TREES • FOOD • A BRIGHTER TOMORROW
            </p>

        </div>

        {{-- Login Form --}}
        <div class="login-body">

            <div class="text-center mb-4">

                <h4 class="welcome-title">
                    Welcome Back!
                </h4>

                <p class="welcome-text mb-0">
                    Sign in to access the CAAC Management System.
                </p>

            </div>

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>

                    @foreach ($errors->all() as $error)
                        <span class="mb-0">{{ $error }}</span>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST">

                @csrf

                {{-- Email --}}
                <div class="mb-3">

                    <label for="email" class="form-label">
                        Email Address
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </span>

                        <input
                            type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email"
                            required
                            autofocus
                        >

                    </div>

                    @error('email')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Password --}}
                <div class="mb-3">

                    <label for="password" class="form-label">
                        Password
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword()"
                            aria-label="Toggle password visibility"
                        >
                            <i class="bi bi-eye" id="passwordIcon"></i>
                        </button>

                    </div>

                </div>

                {{-- Remember Me --}}
                <div class="form-check mb-4">

                    <input
                        type="checkbox"
                        class="form-check-input"
                        id="remember"
                        name="remember"
                    >

                    <label class="form-check-label text-muted"
                           for="remember">
                        Remember me
                    </label>

                </div>

                {{-- Login --}}
                <button type="submit" class="btn btn-caac w-100 mb-3">

                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Login to Your Account

                </button>

                {{-- Register --}}
                <a href="{{ route('registration') }}"
                   class="btn btn-register w-100">

                    <i class="bi bi-person-plus me-2"></i>
                    Create an Account

                </a>

            </form>

        </div>

        {{-- Footer --}}
        <div class="login-footer">

            <div class="fw-semibold" style="color: #06452B;">
                CAAC Management System
            </div>

            <div class="mt-1">
                Together We Grow. Together We Prosper.
            </div>

            <div class="mt-2">
                &copy; {{ date('Y') }} All Rights Reserved.
            </div>

        </div>

    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const icon = document.getElementById('passwordIcon');

        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>

</body>
</html>
