
@php
    $bisaUbah = in_array(auth()->user()->role, ['admin', 'pustakawan']);
    $bisaHapus = auth()->user()->role === 'admin';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Anggota dan Kartu</title>
    <link rel="stylesheet" href="{{ asset('css/fasilitas.css') }}">
    <style>
        .aksi {
            flex-wrap: wrap;
        }

        .btn-cetak {
            background: var(--apple);
            color: var(--bistre);
        }

        .btn-cetak:hover {
            background: var(--flax);
        }

        .aksi form {
            display: inline;
        }

        @media (max-width: 700px) {
            .tabel-wrap {
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <header>
        <div>
            <h1>Perpustakaan Digital</h1>
            <p>Anggota dan Kartu</p>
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

        <h2>Daftar Anggota Perpustakaan</h2>

        <div class="panel">
            <div class="tabel-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No. Kartu</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Tipe Keanggotaan</th>
                            <th>Berlaku Sampai</th>
                            @if($bisaUbah)
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($anggota as $a)
                            <tr>
                                <td>{{ $a->nomor_kartu }}</td>
                                <td>{{ $a->nama }}</td>
                                <td>{{ $a->email }}</td>
                                <td>{{ $a->no_telepon }}</td>
                                <td>{{ $a->tipeKeanggotaan->nama_tipe }}</td>
                                <td>{{ $a->tanggal_berakhir }}</td>

                                @if($bisaUbah)
                                    <td>
                                        <div class="aksi">
                                            <a href="{{ route('anggota.kartu', $a->id) }}"
                                               target="_blank"
                                               class="btn btn-cetak">
                                                Cetak Kartu
                                            </a>

                                            <a href="{{ route('anggota.edit', $a->id) }}"
                                               class="btn btn-ubah">
                                                Edit
                                            </a>

                                            @if($bisaHapus)
                                                <form action="{{ route('anggota.destroy', $a->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-hapus">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $bisaUbah ? 7 : 6 }}" class="kosong">
                                    Belum ada data anggota.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($bisaUbah)
            <h2>Tambah Anggota Baru</h2>

            <div class="panel">
                <p>Untuk menambahkan anggota, gunakan formulir berikut.</p>
                <a href="{{ route('anggota.create') }}" class="btn btn-utama">
                    + Tambah Anggota
                </a>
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
