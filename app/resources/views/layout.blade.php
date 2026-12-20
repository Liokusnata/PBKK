<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'EcoReport')</title>
    <style>
        :root{--green:#166534;--green2:#22c55e;--ink:#17211b;--muted:#64748b;--line:#e2e8f0}
        *{box-sizing:border-box}body{margin:0;font-family:Segoe UI,Arial,sans-serif;color:var(--ink);background:#f4f7f5}
        a{color:var(--green);text-decoration:none}.nav{background:white;border-bottom:1px solid var(--line);padding:12px 5%}
        .nav-inner{max-width:1180px;margin:auto;display:flex;align-items:center;justify-content:space-between}
        .brand{font-weight:800;font-size:20px;color:var(--green)}.navlinks{display:flex;gap:18px;align-items:center}
        .container{max-width:1180px;margin:28px auto;padding:0 20px}.card{background:white;border:1px solid var(--line);border-radius:14px;padding:22px;margin-bottom:18px}
        .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px}.stat{padding:18px;border-radius:12px;background:#eef8f1}
        .stat strong{display:block;font-size:28px;color:var(--green)}.btn{border:0;border-radius8px;border-radius:8px;background:var(--green);color:white;padding:10px 14px;cursor:pointer;display:inline-block}
        .btn.secondary{background:#e8eee9;color:var(--ink)}.btn.danger{background:#b91c1c}input,textarea,select{width:100%;padding:10px;border:1px solid #cbd5e1;border-radius8px;border-radius:8px;margin-top:6px}
        label{display:block;font-weight:650;margin-top:12px}.error{color:#b91c1c;font-size:13px}.alert{padding:12px;border-radius8px;background:#dcfce7;color:#166534;margin-bottom:16px}
        table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:11px;border-bottom:1px solid var(--line);vertical-align:top}
        .badge{padding:4px 8px;border-radius:999px;background:#e2e8f0;font-size12px}.badge.closed{background:#dcfce7;color:#166534}.badge.new{background:#dbeafe;color:#1e40af}
        .muted{color:var(--muted)}.actions{display:flex;gap8px}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
        @media(max-width:700px){.nav-inner,.navlinks{flex-wrap:wrap}.form-grid{grid-template-columns:1fr}.actions{flex-direction:column}}
    </style>
</head>
<body>
<nav class="nav"><div class="nav-inner">
    <a class="brand" href="{{ auth()->check() ? route('dashboard') : route('login') }}">EcoReport</a>
    @auth
    <div class="navlinks">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('reports.index') }}">Laporan</a>
        <a href="{{ route('reports.create') }}">Buat Laporan</a>
        <span class="badge">{{ auth()->user()->role }}</span>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn secondary" type="submit">Keluar</button></form>
    </div>
    @endauth
</div></nav>
<main class="container">
    @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
    @yield('content')
</main>
</body>
</html>
