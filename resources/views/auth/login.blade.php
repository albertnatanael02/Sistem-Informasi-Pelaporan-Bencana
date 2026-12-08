
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIPB</title>
</head>
<body>
    <h1>Login SIPB</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif

    <form method="POST" action="{{ route('login.process') }}">
        @csrf

        <div>
            <label>Username</label>
            <input
                type="text"
                name="username"
                value="{{ old('username') }}"
                required
                autofocus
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

        <button type="submit">Login</button>
    </form>

    <p>
        Belum memiliki akun?
        <a href="{{ route('register') }}">Registrasi</a>
    </p>

    <a href="{{ route('home') }}">Kembali ke Homepage</a>
</body>
</html>
