<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SI-POS') - SI-POS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --green: #198754;
            --green-dark: #146c43;
            --green-soft: #E8F5E9;
            --green-mid: #d7efe0;
            --ink: #1f2d3d;
            --muted: #6c7a89;
            --line: #e7ecef;
            --bg: #F5F6F8;
            --card: #ffffff;
            --sidebar: #0f5132;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--ink);
            margin: 0;
            min-height: 100vh;
        }
        .app-shell { display: flex; min-height: 100vh; }
        .sidebar {
            width: 270px;
            background: linear-gradient(180deg, #0f5132 0%, #146c43 100%);
            color: #fff;
            padding: 0;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            overflow-y: auto;
            z-index: 1030;
            transition: transform .25s ease;
        }
        .brand {
            padding: 24px 22px;
            border-bottom: 1px solid rgba(255,255,255,.12);
            display: flex; align-items: center; gap: 14px;
        }
        .brand-mark {
            width: 44px; height: 44px; border-radius: 14px;
            background: rgba(255,255,255,.18);
            display: grid; place-items: center; font-size: 22px; flex-shrink: 0;
        }
        .brand h1 { font-size: 20px; font-weight: 800; margin: 0; letter-spacing: .3px; }
        .brand p { margin: 2px 0 0; font-size: 11px; color: rgba(255,255,255,.75); line-height: 1.4; }
        .nav-section { padding: 16px 14px 6px; font-size: 10px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; color: rgba(255,255,255,.55); }
        .side-nav { list-style: none; margin: 0; padding: 8px 10px 20px; }
        .side-nav li { margin-bottom: 3px; }
        .side-nav a {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 14px; border-radius: 12px;
            color: rgba(255,255,255,.86); text-decoration: none;
            font-size: 14px; font-weight: 500; transition: all .15s ease;
        }
        .side-nav a .bi { font-size: 17px; width: 20px; text-align: center; opacity: .9; }
        .side-nav a:hover { background: rgba(255,255,255,.1); color: #fff; }
        .side-nav a.active { background: #fff; color: var(--green-dark); font-weight: 700; box-shadow: 0 6px 18px rgba(0,0,0,.08); }
        .side-nav a.active .bi { opacity: 1; }
        .main-wrap { margin-left: 270px; flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .topbar {
            background: rgba(255,255,255,.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--line);
            padding: 14px 28px;
            display: flex; align-items: center; justify-content: space-between; gap: 16px;
            position: sticky; top: 0; z-index: 1020;
        }
        .topbar-left { display: flex; align-items: center; gap: 14px; }
        .toggle-btn {
            display: none; width: 42px; height: 42px; border-radius: 10px;
            border: 1px solid var(--line); background: #fff; color: var(--ink);
            align-items: center; justify-content: center; font-size: 20px;
        }
        .page-title { margin: 0; font-size: 20px; font-weight: 800; color: var(--ink); }
        .page-sub { margin: 2px 0 0; font-size: 12px; color: var(--muted); }
        .user-pill { display: flex; align-items: center; gap: 12px; }
        .user-avatar {
            width: 40px; height: 40px; border-radius: 12px; background: var(--green-soft);
            color: var(--green); display: grid; place-items: center; font-weight: 800; font-size: 15px;
        }
        .user-meta .name { font-size: 13px; font-weight: 700; line-height: 1.2; }
        .user-meta .role { font-size: 11px; color: var(--muted); }
        .content { padding: 28px; flex: 1; position: relative; }
        .page-bg {
            position: fixed; top: 0; left: 270px; right: 0; bottom: 0; z-index: 0;
            background-position: center; background-size: cover; background-repeat: no-repeat;
            pointer-events: none;
        }
        .page-bg .overlay { position: absolute; inset: 0; background: #f5f6f8; }
        .content-inner { position: relative; z-index: 1; }
        .card {
            border: 1px solid #e9edef; border-radius: 18px;
            box-shadow: 0 4px 18px rgba(31,45,61,.04);
        }
        .card-header {
            background: #fff; border-bottom: 1px solid var(--line);
            padding: 16px 20px; border-radius: 18px 18px 0 0 !important;
            font-weight: 700;
        }
        .stat-card {
            background: #fff; border: 1px solid #e9edef; border-radius: 18px;
            padding: 20px; display: flex; align-items: center; gap: 16px;
            box-shadow: 0 4px 18px rgba(31,45,61,.04); height: 100%;
        }
        .stat-icon {
            width: 54px; height: 54px; border-radius: 16px; display: grid; place-items: center;
            font-size: 24px; flex-shrink: 0;
        }
        .stat-icon.green { background: #e8f5e9; color: #198754; }
        .stat-icon.blue { background: #e7f1ff; color: #0d6efd; }
        .stat-icon.orange { background: #fff3e0; color: #f57c00; }
        .stat-icon.purple { background: #f3e8ff; color: #7c3aed; }
        .stat-icon.teal { background: #e6fffb; color: #0f766e; }
        .stat-label { font-size: 12px; color: var(--muted); font-weight: 600; margin-bottom: 4px; }
        .stat-value { font-size: 28px; font-weight: 800; color: var(--ink); line-height: 1; }
        .btn-brand {
            background: var(--green); color: #fff; border: none; font-weight: 700;
            border-radius: 10px; padding: 10px 18px;
        }
        .btn-brand:hover { background: var(--green-dark); color: #fff; }
        .btn-soft {
            background: var(--green-soft); color: var(--green-dark); border: none; font-weight: 700;
            border-radius: 10px; padding: 10px 18px;
        }
        .btn-soft:hover { background: #d7efe0; color: var(--green-dark); }
        .table { margin: 0; vertical-align: middle; }
        .table thead th {
            font-size: 12px; text-transform: uppercase; letter-spacing: .5px;
            color: #5f6f7f; font-weight: 700; border-bottom-width: 1px;
            padding: 14px 16px; background: #fbfcfd; white-space: nowrap;
        }
        .table tbody td { padding: 14px 16px; font-size: 14px; }
        .badge-cat { padding: 6px 10px; border-radius: 999px; font-weight: 700; font-size: 11px; }
        .badge-anak { background: #e8f5e9; color: #198754; }
        .badge-ibu { background: #fff0f3; color: #d63384; }
        .badge-lansia { background: #fff3e0; color: #e65100; }
        .form-label { font-weight: 600; font-size: 13px; color: #34495e; margin-bottom: 6px; }
        .form-control, .form-select {
            border-radius: 10px; border: 1px solid #dbe3ea; padding: 10px 14px; font-size: 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #86c9a8; box-shadow: 0 0 0 .2rem rgba(25,135,84,.1);
        }
        .page-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; margin-bottom: 22px; flex-wrap: wrap; }
        .page-header .title { font-size: 24px; font-weight: 800; margin: 0; }
        .page-header .subtitle { color: var(--muted); margin: 4px 0 0; font-size: 14px; }
        .empty-state { padding: 48px 20px; text-align: center; color: var(--muted); }
        .empty-state .bi { font-size: 42px; color: #b9c7b9; display: block; margin-bottom: 10px; }
        .avatar-lg {
            width: 84px; height: 84px; border-radius: 22px; object-fit: cover;
            background: var(--green-soft); color: var(--green); display: grid; place-items: center;
            font-size: 30px; font-weight: 800; flex-shrink: 0;
        }
        .detail-label { font-size: 11px; font-weight: 700; color: #7a8a99; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 4px; }
        .detail-value { font-size: 14px; font-weight: 600; color: var(--ink); }
        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.35); z-index: 1025; }
        .sidebar-overlay.show { display: block; }
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-wrap { margin-left: 0; }
            .page-bg { left: 0; }
            .toggle-btn { display: inline-flex; }
            .content { padding: 20px; }
            .topbar { padding: 12px 18px; }
            .user-meta { display: none; }
        }
        @media (max-width: 575.98px) {
            .stat-value { font-size: 24px; }
            .page-header .title { font-size: 20px; }
        }
        @media print {
            .sidebar, .topbar, .no-print { display: none !important; }
            .main-wrap { margin-left: 0 !important; }
            .content { padding: 0 !important; }
            .page-bg { display: none !important; }
            .card { box-shadow: none !important; }
        }
    </style>
    @stack('styles')
</head>
<body>
@php
    $setting = $siteSetting ?? null;
    $bgUrl = $setting && $setting->background_image ? asset('storage/' . $setting->background_image) : null;
    $bgPos = $setting->background_position ?? 'center';
    $bgSize = $setting->background_size ?? 'cover';
    $bgOpacity = $setting->overlay_opacity ?? 20;
    $overlayColor = 'rgba(245,246,248,' . (1 - ($bgOpacity/100)) . ')';
    $user = auth()->user();
    $initial = strtoupper(mb_substr($user->name ?? 'U', 0, 1));
    function navActive($patterns) {
        foreach ((array)$patterns as $p) { if (request()->routeIs($p) || request()->is($p)) return 'active'; }
        return '';
    }
@endphp
<div class="app-shell">
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="brand-mark"><i class="bi bi-heart-pulse-fill"></i></div>
            <div>
                <h1>SI-POS</h1>
                <p>Sistem Informasi Posyandu</p>
            </div>
        </div>

        <div class="nav-section">Menu Utama</div>
        <ul class="side-nav">
            <li><a href="{{ route('dashboard') }}" class="{{ navActive('dashboard') }}"><i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span></a></li>
            <li><a href="{{ route('patients.index') }}" class="{{ request()->routeIs('patients.*') && !request()->routeIs('patients.anak') && !request()->routeIs('patients.ibu_hamil') && !request()->routeIs('patients.lansia') ? 'active' : '' }}"><i class="bi bi-people-fill"></i><span>Data Pasien</span></a></li>
        </ul>

        <div class="nav-section">Kategori Pasien</div>
        <ul class="side-nav">
            <li><a href="{{ route('patients.index', ['category' => 'anak']) }}" class="{{ request('category') == 'anak' ? 'active' : '' }}"><i class="bi bi-emoji-smile-fill"></i><span>Data Anak/Balita</span></a></li>
            <li><a href="{{ route('patients.index', ['category' => 'ibu_hamil']) }}" class="{{ request('category') == 'ibu_hamil' ? 'active' : '' }}"><i class="bi bi-person-hearts"></i><span>Data Ibu Hamil</span></a></li>
            <li><a href="{{ route('patients.index', ['category' => 'lansia']) }}" class="{{ request('category') == 'lansia' ? 'active' : '' }}"><i class="bi bi-person-walking"></i><span>Data Lansia</span></a></li>
        </ul>

        <div class="nav-section">Layanan</div>
        <ul class="side-nav">
            <li><a href="{{ route('immunizations.index') }}" class="{{ navActive('immunizations.*') }}"><i class="bi bi-shield-plus"></i><span>Data Imunisasi</span></a></li>
            <li><a href="{{ route('examinations.index') }}" class="{{ navActive('examinations.*') }}"><i class="bi bi-clipboard2-pulse-fill"></i><span>Riwayat Pemeriksaan</span></a></li>
            <li><a href="{{ route('medical-histories.index') }}" class="{{ navActive('medical-histories.*') }}"><i class="bi bi-journal-medical"></i><span>Riwayat Penyakit</span></a></li>
            <li><a href="{{ route('schedules.index') }}" class="{{ navActive('schedules.*') }}"><i class="bi bi-calendar-event-fill"></i><span>Jadwal Posyandu</span></a></li>
            <li><a href="{{ route('reports.index') }}" class="{{ navActive('reports.*') }}"><i class="bi bi-file-earmark-bar-graph-fill"></i><span>Laporan</span></a></li>
        </ul>

        @if($user->isAdmin())
        <div class="nav-section">Pengaturan</div>
        <ul class="side-nav">
            <li><a href="{{ route('settings.background') }}" class="{{ navActive('settings.*') }}"><i class="bi bi-image-fill"></i><span>Pengaturan Background</span></a></li>
            <li><a href="{{ route('users.index') }}" class="{{ navActive('users.*') }}"><i class="bi bi-person-gear"></i><span>Manajemen Pengguna</span></a></li>
        </ul>
        @endif

        <div class="nav-section">Akun</div>
        <ul class="side-nav">
            <li>
                <form action="{{ route('logout') }}" method="POST" id="logoutForm">
                    @csrf
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
                        <i class="bi bi-box-arrow-left"></i><span>Logout</span>
                    </a>
                </form>
            </li>
        </ul>
    </aside>

    <div class="main-wrap">
        <header class="topbar">
            <div class="topbar-left">
                <button class="toggle-btn" type="button" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>
                <div>
                    <p class="page-title">@yield('page_title', 'Dashboard')</p>
                    <p class="page-sub">@yield('page_subtitle', 'Sistem Informasi Posyandu Terpadu')</p>
                </div>
            </div>
            <div class="user-pill">
                <div class="user-meta text-end">
                    <div class="name">{{ $user->name }}</div>
                    <div class="role">{{ $user->roleLabel() }}</div>
                </div>
                <div class="user-avatar">{{ $initial }}</div>
            </div>
        </header>

        <main class="content">
            @if($bgUrl)
                <div class="page-bg" style="background-image:url('{{ $bgUrl }}'); background-position: {{ $bgPos }}; background-size: {{ $bgSize }};">
                    <div class="overlay" style="background: {{ $overlayColor }};"></div>
                </div>
            @endif
            <div class="content-inner">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius:14px;">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius:14px;">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(isset($errors) && $errors->any())
                    <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-radius:14px;">
                        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Periksa kembali input Anda:</div>
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('sidebarOverlay').classList.toggle('show');
    }
    function confirmDelete(formId, name) {
        if (confirm('Yakin ingin menghapus ' + name + '? Tindakan ini tidak dapat dibatalkan.')) {
            document.getElementById(formId).submit();
        }
    }
</script>
@stack('scripts')
</body>
</html>
