
<aside class="sidebar">

    <h1 class="logo">SIPB</h1>

    <p class="menu-title">MENU PETUGAS</p>

    <nav class="menu">

        <a href="{{ route('petugas.dashboard') }}"
           class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
            Dashboard Utama
        </a>

        <a href="{{ route('petugas.verifikasi') }}"
           class="{{ request()->routeIs('petugas.verifikasi*') ? 'active' : '' }}">
            Verifikasi Laporan
        </a>

        <a href="{{ route('petugas.penanganan') }}"
           class="{{ request()->routeIs('petugas.penanganan*') ? 'active' : '' }}">
            Status Penanganan
        </a>

        <a href="{{ route('petugas.koordinasi') }}"
           class="{{ request()->routeIs('petugas.koordinasi*') ? 'active' : '' }}">
            Koordinasi
        </a>

        <a href="{{ route('petugas.pengumuman') }}"
           class="{{ request()->routeIs('petugas.pengumuman*') ? 'active' : '' }}">
            Pengumuman Darurat
        </a>

    </nav>

    <form method="POST" action="{{ route('logout') }}" class="logout-form">
        @csrf
        <button type="submit" class="logout">Logout</button>
    </form>

</aside>
