<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>Login - Sistem Manajemen PKL</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #e5e7eb;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            padding: 40px 32px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .logo {
            margin-bottom: 20px;
        }

        .logo img {
            max-width: 80px;
            height: auto;
        }

        .logo h2 {
            font-size: 24px;
            font-weight: 600;
            color: #1f2937;
            margin-top: 12px;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 500;
            color: #374151;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .form-group input:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.2);
        }

        /* Checkbox Styles */
        .checkbox-group {
            display: flex;
            align-items: center;
            margin-bottom: 24px;
            justify-content: space-between;
        }

        .checkbox-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #4b5563;
            cursor: pointer;
        }

        .checkbox-group input[type="checkbox"] {
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .forgot-link{
            font-size: 14px;
            color: #60a5fa;
            text-decoration: none;
        }

        .forgot-link:hover{
            text-decoration: underline;
        }

        /* Tombol Login */
        .btn-login {
            width: 50%;
            padding: 10px;
            background-color: #60a5fa;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-login:hover {
            background-color: #3b82f6;
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: left;
        }

        .alert-error {
            background-color: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        /* Footer */
        .footer {
            margin-top: 24px;
            font-size: 12px;
            color: #9ca3af;
        }

        hr {
            margin: 20px 0;
            border: none;
            border-top: 1px solid #e5e7eb;
        }

         /* Responsif */
         @media (max-width: 480px) {
            .login-container {
                padding: 30px 20px;
            }

            .logo h2 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Logo -->
        <div class="logo">
            <!-- Ganti src dengan path logo Anda -->
            <img src="{{ asset('images/logo.png') }}" alt="Logo PKL" onerror="this.src='https://via.placeholder.com/80?text=PKL'">
            <h2>Sistem Manajemen PKL</h2>
        </div>

        <!-- Pesan Error -->
        @if (session('error'))
            <div class="alert alert-error">
                <strong>Gagal Login:</strong> Email atau password yang Anda masukkan salah.
            </div>
        @endif

        @if ($errors->any())
        <div class="alert alert-error">
            <strong>Gagal Login:</strong> Email atau password yang Anda masukkan salah.
        </div>
        @endif

        <!-- Form Login -->
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="checkbox-group">
                <label>
                    <input type="checkbox" name="remember"> Ingat Saya
                </label>
                {{-- @if (Route::has('password.request'))
                    <a class="forgot-link" href="{{ route('password.request') }}">
                        Lupa Password?
                    </a>
                @endif --}}
                <button type="submit" class="btn-login">
                    Login
                </button>
            </div>
        </form>

        <hr>

        <div class="footer">
            &copy; {{ date('Y') }} Sistem Manajemen PKL - PT Akara Natura Nusantara
        </div>
    </div>
</body>
</html>