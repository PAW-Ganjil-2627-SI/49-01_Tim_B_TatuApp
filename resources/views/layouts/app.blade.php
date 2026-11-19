<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Topik & Bidang Minat')</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Topik & Bidang Minat</h1>
    <p class="deskripsi">Kelola taksonomi topik riset, rumpun ilmu, kata kunci penelitian, dan fokus penelitian.</p>

    @if (session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif
    @yield('content')
</body>
</html>