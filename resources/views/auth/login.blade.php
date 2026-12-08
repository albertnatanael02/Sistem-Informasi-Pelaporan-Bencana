
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIPB</title>
    <link rel="stylesheet" href="{{ asset('assets/css/auth/login.css') }}">
</head>
<body>
    <div class="login-container">
        <h1>Login SIPB</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login.process') }}">
        @csrf

        <div class="form-group">
            <label>Username</label>
            <input
                type="text"
                name="username"
                value="{{ old('username') }}"
                required
                autofocus
                placeholder="Masukkan username"
            >
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                required
                placeholder="Masukkan password"
            >
        </div>

        <button type="submit" class="btn-login">Login</button>
    </form>

    <p class="register-link">
        Belum memiliki akun?
        <a href="{{ route('register') }}">Registrasi</a>
    </p>

    <a href="{{ route('home') }}" class="home-link">Kembali ke Homepage</a>
    </div>
</body>
</html>
