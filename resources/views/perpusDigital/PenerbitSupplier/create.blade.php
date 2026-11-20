<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Penerbit & Supplier</title>
    <link rel="stylesheet" href="{{ asset('css/editPenerbit.css') }}">
</head>
<body class="form-page">

    <header class="form-header">
        <h1>Perpustakaan Digital</h1>
        <p>Penerbit dan Supplier</p>
    </header>

    <main class="form-card">
        @if ($errors->any())
            <div class="alert-err">
                <ul>
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <h2>Tambah Penerbit &amp; Supplier</h2>

        <form method="POST" action="{{ route('penerbit.store') }}">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Penerbit</label>
                    <input type="text" name="nama_penerbit" value="{{ old('nama_penerbit') }}">
                </div>

                <div class="form-group">
                    <label>Nama Supplier</label>
                    <input type="text" name="nama_supplier" value="{{ old('nama_supplier') }}">
                </div>

                <div class="form-group full">
                    <label>Kontak Sales</label>
                    <input type="tel" name="kontak_sales" placeholder="08123xxxxxxx" value="{{ old('kontak_sales') }}">
                </div>

                <div class="form-group full">
                    <label>Alamat</label>
                    <textarea name="alamat" rows="4">{{ old('alamat') }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save">Simpan</button>
                <a href="{{ route('penerbit.index') }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    </main>

</body>
</html>