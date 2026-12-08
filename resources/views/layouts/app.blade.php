<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Katalog dan Buku') - Perpustakaan Digital</title>
    <link rel="stylesheet" href="{{ asset('css/fasilitas.css') }}">
    <link rel="stylesheet" href="{{ asset('css/katalog.css') }}">
</head>
<body>
    <header>
        <div>
            <h1>Perpustakaan Digital</h1>
            <p>@yield('subjudul', 'Katalog dan Buku')</p>
        </div>

        <div class="user">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-terang">Logout</button>
            </form>
        </div>
    </header>

    <main>
        @if(session('success'))
            <div class="notif">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="galat">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
