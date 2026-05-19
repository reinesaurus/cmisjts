<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMIS - Lupa Password</title>

    <link rel="stylesheet" href="{{ asset('css/global/login.css') }}">
</head>

<body>

    <div class="topbar auth-topbar">
        <div class="logo">
            <div class="logo-box">
                <img src="{{ asset('images/logo-jts-icon-512.png') }}" alt="JTS">
            </div>
            PT. Jaya Teknik Sejahtera
        </div>
    </div>

    <div class="container">
        <div class="login-card">

            <div class="login-title">
                Lupa Password
            </div>

            <p class="auth-description">
                Masukkan email yang terdaftar. Sistem akan mengirimkan link untuk reset password.
            </p>

            @if (session('error'))
                <div class="error">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @error('email')
                <div class="error">
                    {{ $message }}
                </div>
            @enderror

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email"
                        required autofocus>
                </div>

                <button type="submit" class="login-btn">
                    Kirim Link Reset
                </button>

                <div class="back-link">
                    <a href="{{ route('login') }}">Kembali ke Login</a>
                </div>
            </form>

        </div>
    </div>

</body>

</html>
