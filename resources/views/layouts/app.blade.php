<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=1">
</head>
<body>
@auth
    @php($lowStockCount = \App\Models\Item::low()->count())
    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ route('dashboard') }}" class="brand">📦 Stok Gudang</a>
            <nav class="nav">
                <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>
                    Stok Barang
                    @if ($lowStockCount)<span class="badge badge-low">{{ $lowStockCount }}</span>@endif
                </a>
                <a href="{{ route('movements.create', 'masuk') }}" @class(['active' => request()->is('transaksi/masuk*')])>+ Barang Masuk</a>
                <a href="{{ route('movements.create', 'keluar') }}" @class(['active' => request()->is('transaksi/keluar*')])>− Barang Keluar</a>
                <a href="{{ route('opname.create') }}" @class(['active' => request()->routeIs('opname.*')])>Stock Opname</a>
                <a href="{{ route('movements.index') }}" @class(['active' => request()->routeIs('movements.index', 'movements.correction')])>Riwayat</a>
                <a href="{{ route('recap.index') }}" @class(['active' => request()->routeIs('recap.*')])>Rekap Bulanan</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('items.index') }}" @class(['active' => request()->routeIs('items.index', 'items.create', 'items.edit')])>Data Barang</a>
                    <a href="{{ route('users.index') }}" @class(['active' => request()->routeIs('users.*')])>Petugas</a>
                @endif
            </nav>
            <div class="userbox">
                <span>{{ auth()->user()->name }} · {{ auth()->user()->roleLabel() }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Keluar</button>
                </form>
            </div>
        </div>
    </header>
@endauth

<main class="container">
    @include('partials.flash')
    @yield('content')
</main>

<script src="{{ asset('js/app.js') }}?v=1"></script>
</body>
</html>
