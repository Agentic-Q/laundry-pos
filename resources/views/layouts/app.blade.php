<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Laundry POS')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, 'Segoe UI', sans-serif; background: #f4f6f8; color: #1f2937; }
        a { color: #2563eb; text-decoration: none; }
        header { background: #0f766e; color: #fff; padding: 14px 24px; display: flex; align-items: center; gap: 24px; }
        header h1 { font-size: 20px; }
        header h1 a { color: #fff; }
        nav { display: flex; gap: 16px; }
        nav a { color: #ccfbf1; font-weight: 600; }
        nav a:hover { color: #fff; }
        main { max-width: 1024px; margin: 24px auto; padding: 0 16px 48px; }
        .card { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,.08); margin-bottom: 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; }
        .stat b { display: block; font-size: 28px; margin-top: 4px; }
        .stat span { color: #6b7280; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px 8px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { color: #6b7280; font-size: 13px; text-transform: uppercase; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 13px; font-weight: 600; background: #e0f2fe; color: #0369a1; }
        .badge.received { background: #e0e7ff; color: #3730a3; }
        .badge.washing { background: #fef3c7; color: #92400e; }
        .badge.drying { background: #ffedd5; color: #9a3412; }
        .badge.ready { background: #dcfce7; color: #166534; }
        .badge.completed { background: #d1fae5; color: #065f46; }
        .badge.cancelled { background: #fee2e2; color: #991b1b; }
        .btn { display: inline-block; background: #0f766e; color: #fff; border: none; border-radius: 8px; padding: 9px 16px; font-weight: 600; cursor: pointer; }
        .btn:hover { background: #115e59; }
        .btn.secondary { background: #e5e7eb; color: #1f2937; }
        .btn.danger { background: #dc2626; }
        input, select, textarea { width: 100%; padding: 9px 10px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 15px; }
        label { display: block; font-weight: 600; font-size: 14px; margin: 12px 0 4px; }
        .flash { background: #dcfce7; color: #166534; border-radius: 8px; padding: 12px 16px; margin-bottom: 16px; }
        .errors { background: #fee2e2; color: #991b1b; border-radius: 8px; padding: 12px 16px; margin-bottom: 16px; }
        .row { display: flex; gap: 12px; align-items: end; flex-wrap: wrap; }
        .row > div { flex: 1; min-width: 140px; }
        .muted { color: #6b7280; }
        .right { text-align: right; }
        h2 { margin-bottom: 12px; }
    </style>
</head>
<body>
<header>
    <h1><a href="{{ route('dashboard') }}">🧺 Laundry POS</a></h1>
    <nav>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('pos.index') }}">Kasir (POS)</a>
        <a href="{{ route('orders.index') }}">Order</a>
        <a href="{{ route('customers.index') }}">Pelanggan</a>
        <a href="{{ route('services.index') }}">Layanan</a>
    </nav>
</header>
<main>
    @if (session('success'))
        <div class="flash">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="errors"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    @yield('content')
</main>
</body>
</html>
