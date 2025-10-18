<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Style -->
    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .auth-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 400px;
            color: #fff;
        }

        .auth-card h3 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: bold;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            border-radius: 12px;
            color: #fff;
        }

        .form-control::placeholder {
            color: #ddd;
        }

        .form-control:focus {
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.4);
        }

        .btn-custom {
            background: #ff6b6b;
            border: none;
            border-radius: 12px;
            padding: 12px;
            width: 100%;
            font-weight: bold;
            color: #fff;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background: #ff4757;
            transform: translateY(-2px);
        }

        .text-small {
            font-size: 0.9rem;
        }

        .alert {
            border-radius: 12px;
        }
    </style>
</head>

<body>
    <div class="auth-card">
        <h3>Register</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li style="color:white">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="mb-3">
                <input type="text" name="name" class="form-control" placeholder="Username"
                    value="{{ old('name') }}">
            </div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email"
                    value="{{ old('email') }}">
            </div>
            <div class="mb-3">
                <select name="role" class="form-control" required>
                    <option value="" disabled selected>Pilih Role</option>
                    <option value="guru" {{ old('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                    <option value="siswa" {{ old('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                    <option value="perpustakawan" {{ old('role') == 'perpustakawan' ? 'selected' : '' }}>Perpustakawan</option>
                </select>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password">
            </div>
            <div class="mb-3">
                <input type="password" name="password_confirmation" class="form-control"
                    placeholder="Konfirmasi Password">
            </div>
            <button type="submit" class="btn-custom">Register</button>
        </form>

        <p class="text-center mt-3 text-small">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-warning fw-bold">Login</a>
        </p>
    </div>
</body>

</html>
