<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMIS - Reset Password</title>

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
                Reset Password
            </div>

            <p class="auth-description">
                Buat password baru untuk akun yang terdaftar pada sistem.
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

            @error('password')
                <div class="error">
                    {{ $message }}
                </div>
            @enderror

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email', $email) }}" placeholder="Masukkan email"
                        required>
                </div>

                <div class="form-group">
                    <label for="password">Password Baru</label>

                    <div class="password-field">
                        <input type="password" id="password" name="password" placeholder="Masukkan password baru"
                            required>

                        <button type="button" class="password-toggle" onclick="togglePassword('password', this)">
                            <span class="eye-icon">👁</span>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>

                    <div class="password-field">
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Masukkan ulang password baru" required>

                        <button type="button" class="password-toggle"
                            onclick="togglePassword('password_confirmation', this)">
                            <span class="eye-icon">👁</span>
                        </button>
                    </div>
                </div>

                <button type="submit" class="login-btn">
                    Reset Password
                </button>

                <div class="back-link">
                    <a href="{{ route('login') }}">Kembali ke Login</a>
                </div>
            </form>

        </div>
    </div>

    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('.eye-icon');

            if (!input) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = '🙈';
            } else {
                input.type = 'password';
                icon.textContent = '👁';
            }
        }
    </script>
</body>

</html>
