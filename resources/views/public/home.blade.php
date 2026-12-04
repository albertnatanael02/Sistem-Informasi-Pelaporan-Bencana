
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Pelaporan Bencana</title>
</head>
<body>
    <h1>Sistem Informasi Pelaporan Bencana</h1>
    <p>Selamat datang di Sistem Informasi Pelaporan Bencana.</p>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if (Auth::guard('masyarakat')->check())
        <p>Anda login sebagai Masyarakat.</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>

    @elseif (Auth::guard('admin')->check())
        <p>Anda login sebagai Admin.</p>
        <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>

    @elseif (Auth::guard('petugas')->check())
        <p>Anda login sebagai Petugas.</p>
        <a href="{{ route('petugas.dashboard') }}">Dashboard Petugas</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>

    @else
        <a href="{{ route('login') }}">Login</a>
        <br>
        <a href="{{ route('register') }}">Registrasi Masyarakat</a>
    @endif
</body>
</html>
