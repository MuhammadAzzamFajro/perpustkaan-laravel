<nav class="col-md-2 d-none d-md-block sidebar app-sidebar">
    <div class="sidebar-sticky">

        <div class="sidebar-header">
            <h3>Perpustakaan</h3>
        </div>

        <ul class="nav flex-column">

            {{-- Dashboard Siswa --}}
            @if (Auth::check() && Auth::user()->role == 'siswa')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}"
                        href="{{ route('siswa.dashboard') }}">
                        <span data-feather="home"></span>
                        <span class="link-text">Dashboard Siswa</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('siswa.buku.index') ? 'active' : '' }}" href="{{ route('siswa.buku.index') }}">
                        <span data-feather="book-open"></span>
                        <span class="link-text">Daftar Buku</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('siswa.peminjaman.index') ? 'active' : '' }}" href="{{ route('siswa.peminjaman.index') }}">
                        <span data-feather="shopping-cart"></span>
                        <span class="link-text">Pinjam Buku</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('siswa.peminjaman.dikembalikan') ? 'active' : '' }}" href="{{ route('siswa.peminjaman.dikembalikan') }}">
                        <span data-feather="corner-up-left"></span>
                        <span class="link-text">Kembalikan Buku</span>
                    </a>
                </li>


            @endif

            {{-- Dashboard Guru --}}
            @if (Auth::check() && Auth::user()->role == 'guru')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}"
                        href="{{ route('guru.dashboard') }}">
                        <span data-feather="home"></span>
                        <span class="link-text">Dashboard Guru</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <span data-feather="users"></span>
                        <span class="link-text">Kelola Siswa</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guru.buku.index') ? 'active' : '' }}" href="{{ route('guru.buku.index') }}">
                        <span data-feather="book-open"></span>
                        <span class="link-text">Daftar Buku</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guru.peminjaman.*') && !request()->routeIs('guru.peminjaman.dikembalikan') ? 'active' : '' }}" href="{{ route('guru.peminjaman.index') }}">
                        <span data-feather="shopping-cart"></span>
                        <span class="link-text">Pinjam Buku</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guru.peminjaman.dikembalikan') ? 'active' : '' }}" href="{{ route('guru.peminjaman.dikembalikan') }}">
                        <span data-feather="corner-up-left"></span>
                        <span class="link-text">Kembalikan Buku</span>
                    </a>
                </li>

            @endif

            {{-- Dashboard Perpustakawan --}}
            @if (Auth::check() && Auth::user()->role == 'perpustakawan')
                <li class="nav-item">
                    {{-- UBAH BAGIAN INI --}}
                    <a class="nav-link {{ request()->routeIs('perpustakawan.dashboard') ? 'active' : '' }}"
                        href="{{ route('perpustakawan.dashboard') }}">
                        <span data-feather="home"></span>
                        {{-- Teks diperpendek dari "Dashboard Perpustakawan" menjadi "Dashboard" --}}
                        <span class="link-text">Dashboard</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('perpustakawan.buku.*') ? 'active' : '' }}" href="{{ route('perpustakawan.buku.index') }}">
                        <span data-feather="book-open"></span>
                        <span class="link-text">Kelola Buku</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('perpustakawan.siswa.*') ? 'active' : '' }}" href="{{ route('perpustakawan.siswa.index') }}">
                        <span data-feather="users"></span>
                        <span class="link-text">Daftar Member</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('perpustakawan.peminjaman.*') ? 'active' : '' }}" href="{{ route('perpustakawan.peminjaman.index') }}">
                        <span data-feather="shopping-cart"></span>
                        <span class="link-text">Daftar Pinjam Buku</span>
                    </a>
                </li>
            @endif
        </ul>

        {{-- Logout --}}
        @auth
            <div class="sidebar-footer mt-auto app-sidebar-footer">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link logout-link" href="{{ route('logout') }}">
                            <span data-feather="log-out"></span>
                            <span class="link-text">Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
        @endauth
    </div>
</nav>
