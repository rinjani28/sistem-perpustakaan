<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="brand-link">
        <img src="{{ asset('adminlte/dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .9">
        <span class="brand-text font-weight-bold">SIM-PERPUS</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="image">
                <img src="{{ asset('adminlte/dist/img/admin-dewi.jpg') }}" class="img-circle elevation-2" alt="Dewi Septi Anjani" style="width: 36px; height: 36px; object-fit: cover;">
            </div>
            <div class="info">
                <a href="{{ route('dashboard') }}" class="d-block font-weight-semibold">Dewi Septi Anjani</a>
                <small class="text-muted">Admin Perpustakaan</small>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-header">MENU UTAMA</li>
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ ($slug ?? '') == 'dashboard' ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('buku.index') }}" class="nav-link {{ ($slug ?? '') == 'buku' ? 'active' : '' }}">
                        <i class="nav-icon fas fa-book"></i>
                        <p>Data Buku</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('kategori.index') }}" class="nav-link {{ ($slug ?? '') == 'kategori' ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tags"></i>
                        <p>Data Kategori</p>
                    </a>
                </li>

                <li class="nav-header">LAYANAN API</li>
                <li class="nav-item">
                    <a href="{{ url('/api/buku') }}" target="_blank" class="nav-link">
                        <i class="nav-icon fas fa-code"></i>
                        <p>
                            JSON API Buku
                            <span class="right badge badge-success">GET</span>
                        </p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
