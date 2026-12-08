
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Masyarakat - SIPB</title>
    <link rel="stylesheet" href="{{ asset('assets/css/auth/register.css') }}">
</head>
<body>
    <div class="register-container">
        <h1>Registrasi Masyarakat</h1>

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register.process') }}">
        @csrf

        <div class="form-group">
            <label>NIK</label>
            <input
                type="text"
                name="nik"
                value="{{ old('nik') }}"
                maxlength="16"
                required
                placeholder="Nomor Induk Kehurangan"
            >
        </div>

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input
                type="text"
                name="nama_masyarakat"
                value="{{ old('nama_masyarakat') }}"
                required
                placeholder="Nama lengkap Anda"
            >
        </div>

        <div class="form-group">
            <label>Nomor HP</label>
            <input
                type="text"
                name="no_hp"
                value="{{ old('no_hp') }}"
                placeholder="Contoh: 081234567890"
            >
        </div>

        <div class="form-group">
            <label>Username</label>
            <input
                type="text"
                name="username"
                value="{{ old('username') }}"
                required
                placeholder="Buat username"
            >
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                minlength="8"
                required
                placeholder="Buat password (minimal 8 karakter)"
            >
        </div>

        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input
                type="password"
                name="password_confirmation"
                minlength="8"
                required
                placeholder="Ulangi password"
            >
        </div>

        <button type="submit" class="btn-register">Daftar</button>
    </form>

    <p class="login-link">
        Sudah memiliki akun?
        <a href="{{ route('login') }}">Login</a>
    </p>
    </div>
</body>
</html>
