<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Perpustakaan Digital</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
    <header>
        <h1>Perpustakaan Digital</h1>
        <div class="user">
            <span>{{ Auth::user()->name }} ({{ Auth::user()->role }})</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </div>
    </header>

    <main>
        <h2>Dashboard</h2>

        <div class="grid">
            <a class="card katalog" href="{{ url('/katalog') }}">
                <h3>Katalog &amp; Buku</h3>
                <p>Kelola data buku, ISBN, pengarang, tahun terbit, dan kategori.</p>
            </a>

            @if(in_array(Auth::user()->role, ['admin', 'pustakawan']))
            <a class="card anggota" href="{{ url('/anggota') }}">
                <h3>Anggota &amp; Kartu</h3>
                <p>Kelola profil anggota, nomor kartu, dan tipe keanggotaan.</p>
            </a>

            <a class="card penerbit" href="{{ url('/penerbit') }}">
                <h3>Penerbit &amp; Supplier</h3>
                <p>Kelola data penerbit, kontak sales, alamat, dan wilayah asal.</p>
            </a>
            @endif

            <a class="card fasilitas" href="{{ route('fasilitas.index') }}">
                <h3>Fasilitas &amp; Area</h3>
                <p>Kelola meja/bilik baca, lantai, stopkontak/WiFi, dan ketersediaan.</p>
            </a>
        </div>
    </main>
</body>
</html>