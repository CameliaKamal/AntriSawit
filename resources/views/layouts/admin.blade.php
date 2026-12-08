<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - AntriSawit</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
    <link rel="stylesheet" href="https://cloudflare.com">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 260px; min-height: 100vh; background-color: #1e293b; color: white; flex-shrink: 0; }
        .sidebar a { color: #cbd5e1; text-decoration: none; padding: 11px 18px; display: block; border-radius: 6px; margin: 4px 12px; font-size: 14px; transition: 0.2s; }
        .sidebar a:hover, .sidebar a.active { background-color: #f37021; color: white; }
        .topbar { background: white; padding: 15px 25px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar py-4">
        <div class="px-4 mb-4 d-flex align-items-center">
            <img src="{{ asset('assets/img/logo/logo-icon.png') }}" alt="Logo" width="36" class="rounded-circle me-2">
            <span class="fs-5 fw-bold">AntriSawit <small class="badge bg-warning text-dark" style="font-size:10px;">ADMIN</small></span>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
        </a>
        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="fas fa-users me-2"></i> Kelola Akun User
        </a>
        <a href="{{ route('admin.sopir.index') }}" class="{{ request()->routeIs('admin.sopir.*') ? 'active' : '' }}">
            <i class="fas fa-id-card me-2"></i> Kelola Data Sopir
        </a>
        <a href="{{ route('admin.antrean.index') }}" class="{{ request()->routeIs('admin.antrean.*') ? 'active' : '' }}">
            <i class="fas fa-truck-loading me-2"></i> Kelola Antrean
        </a>
        <a href="{{ route('admin.penimbangan.index') }}" class="{{ request()->routeIs('admin.penimbangan.*') ? 'active' : '' }}">
            <i class="fas fa-weight me-2"></i> Kelola Penimbangan
        </a>
        <a href="{{ route('admin.riwayat.index') }}" class="{{ request()->routeIs('admin.riwayat.*') ? 'active' : '' }}">
            <i class="fas fa-history me-2"></i> Riwayat Pengiriman
        </a>
        <a href="{{ route('admin.laporan.index') }}" class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
            <i class="fas fa-file-alt me-2"></i> Laporan Pengiriman
        </a>
    </div>

    <!-- Konten Utama -->
    <div class="flex-grow-1">
        <div class="topbar d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-semibold">@yield('header_title', 'Dashboard Panel Admin')</h5>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small"><i class="fas fa-user-shield me-1"></i> {{ Auth::user()->name }}</span>
                <form action="{{ route('auth.logout') }}" method="POST" class="mb-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="fas fa-sign-out-alt me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <div class="p-4">
            @yield('content')
        </div>
    </div>
</div>

</body>
</html>
