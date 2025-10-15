<nav class="col-md-2 d-none d-md-block sidebar">
    <div class="sidebar-sticky">
        
        <div class="sidebar-header text-center py-3">
            <h4 class="fw-bold text-primary">Perpustakaan</h4>
        </div>

        <ul class="nav flex-column">

            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" 
                    href="{{ route('admin.dashboard') }}">
                    <i data-feather="home"></i> <span class="ml-2">Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/books*') ? 'active' : '' }}" 
                    href="{{ route('admin.books.index') }}">
                    <i data-feather="book"></i> <span class="ml-2">Kelola Buku</span>
                </a>
            </li>


        </ul>
    </div>
</nav>
