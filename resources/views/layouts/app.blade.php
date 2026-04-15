<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Sistem Absensi Siswa</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 260px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding-top: 20px;
            z-index: 999;
            overflow-y: auto;
        }

        .sidebar .logo {
            padding: 0 20px 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 20px;
        }

        .sidebar .logo h3 {
            font-size: 18px;
            font-weight: 700;
            margin: 0;
        }

        .sidebar .logo-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar .logo-icon {
            width: 28px;
            height: 28px;
            flex-shrink: 0;
            border-radius: 7px;
        }

        .sidebar .logo p {
            font-size: 12px;
            opacity: 0.8;
            margin: 5px 0 0;
        }

        .sidebar .menu {
            list-style: none;
        }

        .sidebar .menu-group {
            padding-left: 0;
        }

        .sidebar .menu-title {
            padding: 15px 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            opacity: 0.7;
            margin-top: 10px;
        }

        .sidebar .menu-item {
            margin: 0;
        }

        .sidebar .menu-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .sidebar .menu-link:hover,
        .sidebar .menu-link.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
            padding-left: 25px;
        }

        .sidebar .menu-link i {
            margin-right: 12px;
            width: 18px;
            text-align: center;
        }

        /* Main Content */
        .main-wrapper {
            margin-left: 260px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Navbar */
        .navbar-top {
            background-color: white;
            padding: 15px 30px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-top .page-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin: 0;
        }

        .navbar-top .user-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .navbar-top .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-top .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        .navbar-top .dropdown-menu {
            margin-top: 10px;
        }

        .navbar-top .profile-dropdown {
            position: relative;
            cursor: pointer;
        }

        .navbar-top .profile-dropdown .dropdown-toggle::after {
            display: none;
        }

        /* Content */
        .content {
            flex: 1;
            padding: 30px;
        }

        /* Card */
        .card {
            border: none;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            border-radius: 8px 8px 0 0;
            padding: 20px;
        }

        .card-header h5 {
            margin: 0;
            font-weight: 600;
            color: #333;
        }

        .card-body {
            padding: 20px;
        }

        /* Table */
        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #e9ecef;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        /* Alert */
        .alert {
            border: none;
            border-radius: 8px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* Button */
        .btn {
            border-radius: 6px;
            font-weight: 500;
            padding: 8px 16px;
            font-size: 14px;
        }

        .btn-primary {
            background-color: #667eea;
            border-color: #667eea;
        }

        .btn-primary:hover {
            background-color: #5568d3;
            border-color: #5568d3;
        }

        .btn-danger {
            background-color: #f04d4d;
            border-color: #f04d4d;
        }

        .btn-danger:hover {
            background-color: #e03a3a;
            border-color: #e03a3a;
        }

        /* Form */
        .form-control,
        .form-select {
            border-radius: 6px;
            border: 1px solid #ddd;
            padding: 10px 12px;
            font-size: 14px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
            color: #333;
        }

        /* Dashboard Stats */
        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.12);
        }

        .stat-card .icon {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .stat-card .icon-siswa {
            color: #667eea;
        }

        .stat-card .icon-guru {
            color: #764ba2;
        }

        .stat-card .icon-kelas {
            color: #f59e0b;
        }

        .stat-card .icon-absensi {
            color: #10b981;
        }

        .stat-card h4 {
            font-size: 24px;
            font-weight: 700;
            margin: 10px 0;
        }

        .stat-card p {
            margin: 0;
            color: #999;
            font-size: 13px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 80px;
                padding-top: 10px;
            }

            .sidebar .logo,
            .sidebar .menu-title,
            .sidebar .menu-link span {
                display: none;
            }

            .sidebar .menu-link {
                justify-content: center;
                padding: 15px;
            }

            .main-wrapper {
                margin-left: 80px;
            }

            .navbar-top {
                padding: 15px;
            }

            .content {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <div class="logo-brand">
                <img src="{{ asset('favicon.svg') }}" alt="Logo E-Absen Siswa" class="logo-icon">
                <h3>E-Absen Siswa</h3>
            </div>
        </div>

        <ul class="menu">
            <li class="menu-title">MENU UTAMA</li>
            <li class="menu-item">
                <a href="{{ route('dashboard') }}" class="menu-link {{ request()->routeIs('dashboard') || request()->routeIs('home') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="menu-title">DATA MASTER</li>
            <li class="menu-item">
                <a href="{{ route('siswa.index') }}" class="menu-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Data Siswa</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('guru.index') }}" class="menu-link {{ request()->routeIs('guru.*') ? 'active' : '' }}">
                    <i class="bi bi-person-workspace"></i>
                    <span>Data Guru</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('kelas.index') }}" class="menu-link {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
                    <i class="bi bi-door-closed"></i>
                    <span>Data Kelas</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('mapel.index') }}" class="menu-link {{ request()->routeIs('mapel.*') ? 'active' : '' }}">
                    <i class="bi bi-book"></i>
                    <span>Mata Pelajaran</span>
                </a>
            </li>

            <li class="menu-title">ABSENSI</li>
            <li class="menu-item">
                <a href="{{ route('absensi.create') }}" class="menu-link {{ request()->routeIs('absensi.create') ? 'active' : '' }}">
                    <i class="bi bi-pencil-square"></i>
                    <span>Input Absensi</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('absensi.index') }}" class="menu-link {{ request()->routeIs('absensi.index') ? 'active' : '' }}">
                    <i class="bi bi-list-check"></i>
                    <span>Data Absensi</span>
                </a>
            </li>

            <li class="menu-title">LAPORAN</li>
            <li class="menu-item">
                <a href="{{ route('laporan.rekap') }}" class="menu-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Rekap Absensi</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('laporan.absensi') }}" class="menu-link">
                    <i class="bi bi-printer"></i>
                    <span>Cetak Laporan</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('absensi.export-form') }}" class="menu-link {{ request()->routeIs('absensi.export*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-pdf"></i>
                    <span>Export PDF</span>
                </a>
            </li>

            @if(auth()->user()->role === 'admin')
            <li class="menu-title">PENGATURAN</li>
            <li class="menu-item">
                <a href="{{ route('user.index') }}" class="menu-link {{ request()->routeIs('user.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock"></i>
                    <span>Manajemen User</span>
                </a>
            </li>
            @endif
        </ul>
    </div>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Navbar Top -->
        <div class="navbar-top">
            <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
            <div class="user-menu">
                <div class="profile-dropdown dropdown">
                    <button class="user-info dropdown-toggle" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
                        <div>
                            <p style="margin: 0; font-size: 14px; font-weight: 500;">{{ auth()->user()->name }}</p>
                            <p style="margin: 0; font-size: 12px; color: #999;">{{ ucfirst(auth()->user()->role) }}</p>
                        </div>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                        <li><h6 class="dropdown-header">{{ auth()->user()->name }}</h6></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('settings.password') }}">
                                <i class="bi bi-gear"></i> Pengaturan Password
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" style="display: contents;">
                                @csrf
                                <button type="submit" class="dropdown-item" style="border: none; background: none; cursor: pointer; color: #dc3545;">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="content">
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('script')
    
</body>
</html>
