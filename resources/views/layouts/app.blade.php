<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Daftar Topik')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h1>Topik & Bidang Minat</h1>
            <p class="deskripsi">Kelola taksonomi topik riset, rumpun ilmu, kata kunci penelitian, dan fokus penelitian.</p>
        </div>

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

    <div class="card">
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

</body>
</html>