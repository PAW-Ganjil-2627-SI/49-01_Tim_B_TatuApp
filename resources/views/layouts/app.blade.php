<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TATU - Tugas Akhir Telkom University')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { display: flex; min-height: 100vh; background-color: #fcf8fa; color: #333; }
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #8a1e50 0%, #68143b 100%);
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            z-index: 1002;
            box-shadow: 2px 0 8px rgba(138, 30, 80, 0.15);
        }
        .sidebar .brand {
            text-align: center;
            padding: 24px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        }
        .sidebar .brand h2 { font-size: 22px; letter-spacing: 1px; margin-bottom: 4px; color: #fff; }
        .sidebar .brand p { font-size: 11px; color: #fceef4; opacity: 0.9; }
        .sidebar ul { list-style: none; padding-top: 12px; }
        .sidebar ul li a {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            color: #fceef4;
            text-decoration: none;
            border-left: 4px solid transparent;
            transition: all 0.2s ease;
            font-size: 14px;
        }
        .sidebar ul li a:hover, .sidebar ul li a.active {
            background: rgba(255, 255, 255, 0.16);
            border-left-color: #ffffff;
            color: #ffffff;
            font-weight: 600;
        }
        .sidebar ul li a i { margin-right: 12px; width: 20px; text-align: center; }
        .topbar {
            position: fixed !important;
            left: 250px !important;
            right: 0 !important;
            top: 0 !important;
            height: 64px !important;
            background: #fff !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 0 36px !important;
            box-shadow: 0 2px 6px rgba(138, 30, 80, 0.08);
            z-index: 1001;
        }
        .topbar h1 { font-size: 17px; color: #8a1e50; font-weight: 600; margin: 0 !important; }
        .main-content {
            margin-left: 250px;
            margin-top: 64px;
            padding: 28px 36px;
            flex: 1;
            min-width: 0;
        }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        @media (max-width: 768px) {
            body { flex-direction: column; }
            .sidebar { position: static; width: 100%; height: auto; }
            .topbar { position: static !important; left: 0 !important; height: auto !important; padding: 14px 16px !important; flex-wrap: wrap; gap: 10px; }
            .main-content { margin-left: 0; margin-top: 0; padding: 16px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="sidebar">
        <div class="brand">
            <h2>TATU</h2>
            <p>Tugas Akhir Telkom University</p>
        </div>
        <ul>
            <li>
                <a href="{{ route('topik.index') }}" class="{{ request()->routeIs('topik.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-layer-group"></i><span>Topik & Bidang Minat</span>
                </a>
            </li>
            <li>
                <a href="{{ route('dosen.index') }}" class="{{ request()->routeIs('dosen.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-chalkboard-user"></i><span>Data Dosen</span>
                </a>
            </li>
            <li>
                <a href="{{ route('mahasiswa.index') }}" class="{{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-graduate"></i><span>Data Mahasiswa TA</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="topbar">
        <h1>Sistem Informasi Tugas Akhir</h1>

        @auth
            <div style="display: flex; align-items: center; gap: 12px; font-size: 13px;">
                <span>Halo, <strong>{{ auth()->user()->name }}</strong> ({{ ucfirst(auth()->user()->role) }})</span>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="buttonhapus">Logout</button>
                </form>
            </div>
        @endauth
    </div>

    <div class="main-content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>