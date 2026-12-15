<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=12">
    {{-- Pulihkan status sidebar sebelum halaman tampil, supaya tidak berkedip. --}}
    <script>if (localStorage.getItem('sidebar') === 'collapsed') document.documentElement.classList.add('sb-collapsed');</script>
</head>
<body>
@auth
    @php
        $user = auth()->user();
        $lowStockCount = \App\Models\Item::low()->count();
        $menu = [
            'Utama' => [
                ['route' => 'dashboard', 'active' => ['dashboard'], 'icon' => 'home', 'label' => 'Dashboard', 'badge' => $lowStockCount],
            ],
            'Transaksi' => [
                ['route' => ['movements.create', 'masuk'], 'active' => 'transaksi/masuk*', 'icon' => 'in', 'label' => 'Barang Masuk'],
                ['route' => ['movements.create', 'keluar'], 'active' => 'transaksi/keluar*', 'icon' => 'out', 'label' => 'Barang Keluar'],
                ['route' => 'opname.create', 'active' => ['opname.*'], 'icon' => 'clipboard', 'label' => 'Stock Opname'],
            ],
            'Laporan' => [
                ['route' => 'movements.index', 'active' => ['movements.index', 'movements.correction'], 'icon' => 'clock', 'label' => 'Riwayat'],
                ['route' => 'recap.index', 'active' => ['recap.*'], 'icon' => 'chart', 'label' => 'Rekap Bulanan'],
            ],
        ];
        if ($user->isAdmin()) {
            $menu['Data Master'] = [
                ['route' => 'items.index', 'active' => ['items.index', 'items.create', 'items.edit'], 'icon' => 'tag', 'label' => 'Data Barang'],
                ['route' => ['master.index', 'kategori'], 'active' => 'master/kategori*', 'icon' => 'folder', 'label' => 'Kategori'],
                ['route' => ['master.index', 'satuan'], 'active' => 'master/satuan*', 'icon' => 'scale', 'label' => 'Satuan'],
                ['route' => ['master.index', 'supplier'], 'active' => 'master/supplier*', 'icon' => 'truck', 'label' => 'Supplier'],
                ['route' => ['master.index', 'tujuan'], 'active' => 'master/tujuan*', 'icon' => 'pin', 'label' => 'Tujuan'],
            ];
            $menu['Pengaturan'] = [
                ['route' => 'users.index', 'active' => ['users.*'], 'icon' => 'users', 'label' => 'Petugas'],
            ];
        }
        $initials = collect(explode(' ', $user->name))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('');
    @endphp

    <div class="app">
        <aside class="sidebar" id="sidebar" aria-label="Menu utama">
            <a href="{{ route('dashboard') }}" class="sidebar-brand" title="Stok Gudang · PT. Asietex Sinar Indopratama">
                <span class="brand-logo"><img src="{{ asset('images/asietex-logo.png') }}" alt="PT. Asietex Sinar Indopratama"></span>
                <span class="brand-text">Sistem Stok Gudang</span>
            </a>

            <nav class="side-nav">
                @foreach ($menu as $section => $links)
                    <div class="nav-section"><span>{{ $section }}</span></div>
                    @foreach ($links as $link)
                        @php
                            $isActive = is_array($link['active']) ? request()->routeIs(...$link['active']) : request()->is($link['active']);
                            $url = is_array($link['route']) ? route($link['route'][0], $link['route'][1]) : route($link['route']);
                        @endphp
                        <a href="{{ $url }}" @class(['nav-link', 'active' => $isActive]) title="{{ $link['label'] }}">
                            @include('partials.icon', ['name' => $link['icon']])
                            <span class="nav-text">{{ $link['label'] }}</span>
                            @if (! empty($link['badge']))
                                <span class="nav-badge" title="{{ $link['badge'] }} barang perlu dipesan">{{ $link['badge'] }}</span>
                            @endif
                        </a>
                    @endforeach
                @endforeach
            </nav>

            <div class="sidebar-foot">
                <span class="nav-text">Transaksi tidak bisa diubah atau dihapus. Salah input? Gunakan <strong>Koreksi</strong>.</span>
            </div>
        </aside>
        <div class="sidebar-overlay" data-sidebar-close></div>

        <div class="main">
            <header class="topbar">
                <button type="button" class="icon-btn" data-sidebar-toggle aria-controls="sidebar" aria-label="Buka atau tutup menu" title="Buka/tutup menu">
                    @include('partials.icon', ['name' => 'menu'])
                </button>
                <div class="topbar-title" title="Tanggal hari ini">@include('partials.icon', ['name' => 'clock']) {{ now()->translatedFormat('l, d F Y') }}</div>
                <div class="topbar-user">
                    <span class="avatar" aria-hidden="true">{{ $initials }}</span>
                    <span class="who"><strong>{{ $user->name }}</strong><small>{{ $user->roleLabel() }}</small></span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-logout" title="Keluar dari aplikasi">
                            @include('partials.icon', ['name' => 'logout'])<span>Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="content">
                @include('partials.flash')
                @yield('content')
            </main>
        </div>
    </div>
@else
    <main class="guest">
        @include('partials.flash')
        @yield('content')
    </main>
@endauth

<script src="{{ asset('js/app.js') }}?v=11"></script>
</body>
</html>
