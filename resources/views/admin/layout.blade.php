<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">
<title>@yield('title', 'Admin') &middot; Nurul Ikhwan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background:#f4f6f9; }
        .sidebar { min-height:100vh; background:#2F5220; width:250px; }
        .sidebar a { color:#DCE8D2; display:block; padding:.55rem 1rem; text-decoration:none; font-size:.92rem; }
        .sidebar a:hover, .sidebar a.active { background:#3F6B29; color:#fff; }
        .sidebar .brand { color:#fff; font-weight:600; padding:1rem; border-bottom:1px solid #3F6B29; }
        .sidebar .group-title { color:#A9C29A; font-size:.72rem; text-transform:uppercase; padding:.8rem 1rem .2rem; letter-spacing:.05em; }
        .main-wrap { flex:1; min-width:0; }
        .topbar { background:#fff; border-bottom:1px solid #e3e6ea; padding:.6rem 1rem; }
        .content { padding:1.25rem; }
        .card { border:none; box-shadow:0 1px 3px rgba(0,0,0,.08); }
    </style>
</head>
<body>
<div class="d-flex">
    <nav class="sidebar d-flex flex-column">
        <div class="brand"><i class="bi bi-shield-lock"></i> Nurul Ikhwan Admin</div>
        <div class="flex-grow-1 overflow-auto">
            @php($isFullAdmin = strtolower(optional(Auth::guard('web')->user()->role)->name) === 'admin')

            @if ($isFullAdmin)
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>

                <div class="group-title">Inventori</div>
                <a href="{{ route('admin.barang.index') }}" class="{{ request()->routeIs('admin.barang.*') ? 'active' : '' }}"><i class="bi bi-box-seam"></i> Barang</a>
                <a href="{{ route('admin.barang-harga.index') }}" class="{{ request()->routeIs('admin.barang-harga.*') ? 'active' : '' }}"><i class="bi bi-cash-coin"></i> Harga Barang</a>
                <a href="{{ route('admin.barang-masuk.index') }}" class="{{ request()->routeIs('admin.barang-masuk.*') ? 'active' : '' }}"><i class="bi bi-box-arrow-in-down"></i> Barang Masuk</a>
                <a href="{{ route('admin.barang-masuk-inv.index') }}" class="{{ request()->routeIs('admin.barang-masuk-inv.*') ? 'active' : '' }}"><i class="bi bi-receipt"></i> Invoice Masuk</a>
                <a href="{{ route('admin.supplier.index') }}" class="{{ request()->routeIs('admin.supplier.*') ? 'active' : '' }}"><i class="bi bi-truck"></i> Supplier</a>
                <a href="{{ route('admin.pembeli.index') }}" class="{{ request()->routeIs('admin.pembeli.*') ? 'active' : '' }}"><i class="bi bi-person-badge"></i> Pembeli</a>
                <a href="{{ route('admin.penjualan.index') }}" class="{{ request()->routeIs('admin.penjualan.*') ? 'active' : '' }}"><i class="bi bi-cart-check"></i> Penjualan</a>
                <a href="{{ route('admin.detail-penjualan.index') }}" class="{{ request()->routeIs('admin.detail-penjualan.*') ? 'active' : '' }}"><i class="bi bi-list-ul"></i> Detail Penjualan</a>

                <div class="group-title">Toko Online</div>
                <a href="{{ route('admin.category.index') }}" class="{{ request()->routeIs('admin.category.*') ? 'active' : '' }}"><i class="bi bi-tags"></i> Kategori</a>
                <a href="{{ route('admin.product.index') }}" class="{{ request()->routeIs('admin.product.*') ? 'active' : '' }}"><i class="bi bi-bag"></i> Produk</a>
                <a href="{{ route('admin.shop.index') }}" class="{{ request()->routeIs('admin.shop.*') ? 'active' : '' }}"><i class="bi bi-shop"></i> Toko</a>
                <a href="{{ route('admin.order.index') }}" class="{{ request()->routeIs('admin.order.*') ? 'active' : '' }}"><i class="bi bi-bag-check"></i> Order</a>
                <a href="{{ route('admin.cart.index') }}" class="{{ request()->routeIs('admin.cart.*') ? 'active' : '' }}"><i class="bi bi-cart3"></i> Keranjang</a>

                <div class="group-title">Qurban</div>
                <a href="{{ route('admin.tabungan-qurban.index') }}" class="{{ request()->routeIs('admin.tabungan-qurban.*') ? 'active' : '' }}"><i class="bi bi-piggy-bank"></i> Tabungan Qurban</a>
            @endif

            <div class="group-title">Layar TV</div>
            <a href="{{ route('admin.pengaturan-waktu-sholat.edit') }}" class="{{ request()->routeIs('admin.pengaturan-waktu-sholat.*') ? 'active' : '' }}"><i class="bi bi-geo-alt"></i> Lokasi &amp; Waktu Sholat</a>
            <a href="{{ route('admin.jadwal-sholat.index') }}" class="{{ request()->routeIs('admin.jadwal-sholat.*') ? 'active' : '' }}"><i class="bi bi-clock-history"></i> Jadwal Sholat</a>
            <a href="{{ route('admin.keuangan-masjid.index') }}" class="{{ request()->routeIs('admin.keuangan-masjid.*') ? 'active' : '' }}"><i class="bi bi-wallet2"></i> Laporan Keuangan</a>
            <a href="{{ route('admin.galeri-kegiatan.index') }}" class="{{ request()->routeIs('admin.galeri-kegiatan.*') ? 'active' : '' }}"><i class="bi bi-images"></i> Galeri Kegiatan</a>
            <a href="{{ route('admin.pengaturan-qobliyah.edit') }}" class="{{ request()->routeIs('admin.pengaturan-qobliyah.*') ? 'active' : '' }}"><i class="bi bi-hourglass-split"></i> Hitung Mundur Qobliyah</a>
            <a href="{{ route('tv-nuris') }}" target="_blank"><i class="bi bi-display"></i> Lihat Layar TV</a>

            @if ($isFullAdmin)
                <div class="group-title">Pengaturan</div>
                <a href="{{ route('admin.user.index') }}" class="{{ request()->routeIs('admin.user.*') ? 'active' : '' }}"><i class="bi bi-people"></i> User</a>
                <a href="{{ route('admin.role.index') }}" class="{{ request()->routeIs('admin.role.*') ? 'active' : '' }}"><i class="bi bi-person-gear"></i> Role</a>
                <a href="{{ route('admin.menu.index') }}" class="{{ request()->routeIs('admin.menu.*') ? 'active' : '' }}"><i class="bi bi-list-nested"></i> Menu</a>
                <a href="{{ route('admin.menu-role.index') }}" class="{{ request()->routeIs('admin.menu-role.*') ? 'active' : '' }}"><i class="bi bi-diagram-3"></i> Menu per Role</a>
                <a href="{{ route('admin.pageinfo.index') }}" class="{{ request()->routeIs('admin.pageinfo.*') ? 'active' : '' }}"><i class="bi bi-info-circle"></i> Page Info</a>
                <a href="{{ route('admin.sekilas-info.index') }}" class="{{ request()->routeIs('admin.sekilas-info.*') ? 'active' : '' }}"><i class="bi bi-megaphone"></i> Sekilas Info</a>
            @endif
        </div>
    </nav>

    <div class="main-wrap">
        <div class="topbar d-flex justify-content-between align-items-center">
            <div class="fw-semibold">@yield('title', 'Dashboard')</div>
            <form action="{{ route('admin-nuris.logout') }}" method="POST" class="m-0">
                @csrf
                <span class="me-2 text-muted small">{{ Auth::guard('web')->user()->name ?? '' }}</span>
                <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-box-arrow-right"></i> Logout</button>
            </form>
        </div>
        <div class="content">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
