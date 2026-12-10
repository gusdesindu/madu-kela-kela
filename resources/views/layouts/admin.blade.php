<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Madu Kela Kela</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-body">
    <aside class="admin-sidebar" id="adminSidebar">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}">
            <span class="brand-mark">MK</span>
            <span>Madu Kela Kela</span>
        </a>

        <nav class="admin-nav" aria-label="Navigasi admin">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span>⌂</span> Dashboard</a>
            <a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products') ? 'active' : '' }}"><span>▦</span> Kelola Produk</a>
            <a href="{{ route('admin.stock') }}" class="{{ request()->routeIs('admin.stock') ? 'active' : '' }}"><span>◇</span> Kelola Stok</a>
            <a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders') ? 'active' : '' }}"><span>▤</span> Kelola Pesanan</a>
            <a href="{{ route('admin.customers') }}" class="{{ request()->routeIs('admin.customers') ? 'active' : '' }}"><span>♙</span> Kelola Pelanggan</a>
            <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}"><span>◫</span> Laporan Penjualan</a>
        </nav>

        <a class="admin-logout" href="{{ route('admin.login') }}"><span>↪</span> Keluar</a>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <button class="sidebar-toggle" id="sidebarToggle" type="button" aria-label="Buka menu">☰</button>
            <div>
                <p class="admin-eyebrow">Panel Administrasi</p>
                <h1>@yield('page_title', 'Dashboard')</h1>
            </div>
            <div class="admin-profile">
                <span class="profile-avatar">A</span>
                <div><strong>Admin</strong><small>Pengelola</small></div>
            </div>
        </header>

        <main class="admin-content">
            @yield('content')
        </main>
    </div>

    <script src="{{ asset('js/admin.js') }}" defer></script>
</body>
</html>
