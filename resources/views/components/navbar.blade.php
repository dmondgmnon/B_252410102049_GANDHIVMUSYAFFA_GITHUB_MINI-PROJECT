<header class="navbar">
    <a class="brand" href="{{ route('dashboard') }}">Gudang Bahan Baku</a>
    <nav>
        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'aktif' : '' }}">Dashboard</a>
        <a href="{{ route('pengelolaan') }}"
           class="{{ request()->routeIs('pengelolaan') ? 'aktif' : '' }}">Bahan Baku</a>
        <a href="{{ route('kategori.index') }}"
           class="{{ request()->routeIs('kategori.*') ? 'aktif' : '' }}">Kategori</a>
        <a href="{{ route('profile') }}"
           class="{{ request()->routeIs('profile') ? 'aktif' : '' }}">Profile</a>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" style="background:none;border:none;color:inherit;cursor:pointer;font:inherit;padding:0;">
                Keluar ({{ auth()->user()->username ?? '' }})
            </button>
        </form>
    </nav>
</header>
