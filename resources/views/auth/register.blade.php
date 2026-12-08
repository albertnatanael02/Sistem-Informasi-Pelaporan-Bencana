
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Masyarakat - SIPB</title>
</head>
<body>
    <h1>Registrasi Masyarakat</h1>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif

    <form method="POST" action="{{ route('register.process') }}">
        @csrf

        <div>
            <label>NIK</label>
            <input
                type="text"
                name="nik"
                value="{{ old('nik') }}"
                maxlength="16"
                required
            >
        </div>

        <div>
            <label>Nama Lengkap</label>
            <input
                type="text"
                name="nama_masyarakat"
                value="{{ old('nama_masyarakat') }}"
                required
            >
        </div>

        <div>
            <label>Username</label>
            <input
                type="text"
                name="username"
                value="{{ old('username') }}"
                required
            >
        </div>

        <div>
            <label>Password</label>
            <input
                type="password"
                name="password"
                required
            >
        </div>

        <div>
            <label>Konfirmasi Password</label>
            <input
                type="password"
                name="password_confirmation"
                required
            >
        </div>

        <button type="submit">Daftar</button>
    </form>

    <p>
        Sudah memiliki akun?
        <a href="{{ route('login') }}">Login</a>
    </p>
</body>
</html>
