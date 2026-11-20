@php
    $bisaUbah = in_array(auth()->user()->role, ['admin', 'pustakawan']);
    $bisaHapus = auth()->user()->role === 'admin';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fasilitas dan Area</title>
    <link rel="stylesheet" href="{{ asset('css/fasilitas.css') }}">
</head>
<body>
    <header>
        <div>
            <h1>Perpustakaan Digital</h1>
            <p>Fasilitas dan Area</p>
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

        <h2>Daftar Area Baca</h2>
        <div class="panel">
            <div class="tabel-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Area</th>
                            <th>Lantai</th>
                            <th>Tipe</th>
                            <th>Stopkontak</th>
                            <th>Wifi</th>
                            <th>Status</th>
                            @if($bisaUbah)
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $r)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $r->kode_area }}</td>
                                <td>{{ $r->nama_area }}</td>
                                <td>{{ $r->nomor_lantai }}</td>
                                <td>{{ $r->tipe }}</td>
                                <td>{{ $r->stopkontak ? 'Ya' : 'Tidak' }}</td>
                                <td>{{ $r->wifi ? 'Ya' : 'Tidak' }}</td>
                                <td>
                                    <span class="badge {{ \Illuminate\Support\Str::slug($r->status) }}">{{ $r->status }}</span>
                                </td>
                                @if($bisaUbah)
                                    <td>
                                        <div class="aksi">
                                            <a href="{{ route('fasilitas.edit', $r->id) }}" class="btn btn-ubah">Edit</a>
                                            @if($bisaHapus)
                                                <form method="POST" action="{{ route('fasilitas.destroy', $r->id) }}" onsubmit="return confirm('Hapus area ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-hapus">Hapus</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="kosong">Belum ada data area.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($bisaUbah)
            <h2>Tambah Area Baru</h2>
            <div class="panel">
                <form method="POST" action="{{ route('fasilitas.store') }}">
                    @csrf
                    <div class="form-grid">
                        <div class="field">
                            <label for="kode_area">Kode Area</label>
                            <input type="text" id="kode_area" name="kode_area" value="{{ old('kode_area') }}" placeholder="contoh: A-001">
                        </div>
                        <div class="field">
                            <label for="nama_area">Nama Area</label>
                            <input type="text" id="nama_area" name="nama_area" value="{{ old('nama_area') }}" placeholder="contoh: Bilik 1">
                        </div>
                        <div class="field">
                            <label for="nomor_lantai">Nomor Lantai</label>
                            <input type="number" id="nomor_lantai" name="nomor_lantai" value="{{ old('nomor_lantai') }}" placeholder="contoh: 2">
                        </div>
                        <div class="field">
                            <label for="tipe">Tipe</label>
                            <select id="tipe" name="tipe">
                                <option value="Meja" @selected(old('tipe') === 'Meja')>Meja</option>
                                <option value="Bilik" @selected(old('tipe') === 'Bilik')>Bilik</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="stopkontak">Stopkontak</label>
                            <select id="stopkontak" name="stopkontak">
                                <option value="1" @selected(old('stopkontak', '1') == '1')>Ya</option>
                                <option value="0" @selected(old('stopkontak') === '0')>Tidak</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="wifi">Wifi</label>
                            <select id="wifi" name="wifi">
                                <option value="1" @selected(old('wifi', '1') == '1')>Ya</option>
                                <option value="0" @selected(old('wifi') === '0')>Tidak</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                <option value="Tersedia" @selected(old('status') === 'Tersedia')>Tersedia</option>
                                <option value="Tidak Tersedia" @selected(old('status') === 'Tidak Tersedia')>Tidak Tersedia</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-utama">Simpan</button>
                </form>
            </div>
        @endif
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