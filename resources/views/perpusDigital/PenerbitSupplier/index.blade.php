@php
    $bisaHapus = auth()->user()->role === 'admin';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Penerbit dan Supplier</title>
    <link rel="stylesheet" href="{{ asset('css/penerbit.css') }}">
</head>
<body>
    <header>
        <div>
            <h1>Perpustakaan Digital</h1>
            <p>Penerbit dan Supplier</p>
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
        @if(session('ok'))
            <div class="notif">{{ session('ok') }}</div>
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

        <h2>Daftar Penerbit &amp; Supplier</h2>
        <div class="panel">
            <div class="tabel-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Penerbit</th>
                            <th>Nama Supplier</th>
                            <th>Kontak Sales</th>
                            <th>Alamat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nama_penerbit }}</td>
                                <td>{{ $item->nama_supplier }}</td>
                                <td>{{ $item->kontak_sales }}</td>
                                <td>{{ $item->alamat }}</td>
                                <td>
                                    <form class="status-form" method="POST" action="{{ route('penerbit.status', $item->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()"
                                                class="badge status-select {{ \Illuminate\Support\Str::slug($item->status) }}">
                                            <option value="Diproses" @selected($item->status === 'Diproses')>Diproses</option>
                                            <option value="Berhasil" @selected($item->status === 'Berhasil')>Berhasil</option>
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    <div class="aksi">
                                        <a href="{{ route('penerbit.edit', $item->id) }}" class="btn btn-ubah">Edit</a>
                                        @if($bisaHapus)
                                            <form method="POST" action="{{ route('penerbit.destroy', $item->id) }}"
                                                  onsubmit="return confirm('Hapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-hapus">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="kosong">Belum ada data penerbit.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <a href="{{ route('penerbit.create') }}" class="btn btn-utama">+ Tambah Data Baru</a>
    </main>

    <script>
        document.querySelectorAll('tbody tr').forEach(function (baris) {
            baris.addEventListener('click', function (e) {
                if (e.target.closest('a, button, form')) return;
                var aktif = baris.classList.contains('dipilih');
                document.querySelectorAll('tbody tr.dipilih').forEach(function (b) {
                    b.classList.remove('dipilih');
                });
                if (!aktif) baris.classList.add('dipilih');
            });
        });
    </script>
</body>
</html>