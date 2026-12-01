
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Anggota - Perpustakaan Digital</title>
    <link rel="stylesheet" href="{{ asset('css/fasilitas.css') }}">

    <style>
        .form-anggota {
            max-width: 760px;
            margin: 0 auto;
        }

        .form-anggota .field {
            margin-bottom: 18px;
        }

        .form-anggota textarea {
            width: 100%;
            min-height: 100px;
            padding: 11px 12px;
            border: 2px solid var(--line);
            border-radius: 6px;
            background: #FFF;
            color: var(--bistre);
            font-size: 1rem;
            font-family: inherit;
            resize: vertical;
        }

        .form-anggota textarea:focus {
            outline: none;
            border-color: var(--moss);
            background: #F7FAE6;
            box-shadow: 0 0 0 4px rgba(141, 164, 50, .25);
        }

        .error {
            color: #A33B12;
            font-size: .85rem;
            margin-top: 5px;
        }

        .form-tombol {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }

        .form-tombol a {
            text-decoration: none;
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
        <h2>Edit Data Anggota</h2>

        @if($errors->any())
            <div class="galat">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="panel form-anggota">
            <form action="{{ route('anggota.update', $anggota->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="field">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama"
                        value="{{ old('nama', $anggota->nama) }}"
                        placeholder="Masukkan nama lengkap">

                    @error('nama')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Email</label>
                    <input type="email" name="email"
                        value="{{ old('email', $anggota->email) }}"
                        placeholder="contoh@email.com">

                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Nomor Telepon</label>
                    <input type="text" name="no_telepon"
                        value="{{ old('no_telepon', $anggota->no_telepon) }}"
                        placeholder="Masukkan nomor telepon">

                    @error('no_telepon')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Alamat</label>
                    <textarea name="alamat"
                        placeholder="Masukkan alamat lengkap">{{ old('alamat', $anggota->alamat) }}</textarea>

                    @error('alamat')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Tipe Keanggotaan</label>
                    <select name="tipe_keanggotaan_id">
                        @foreach($daftarTipe as $tipe)
                            <option value="{{ $tipe->id }}"
                                {{ old('tipe_keanggotaan_id', $anggota->tipe_keanggotaan_id) == $tipe->id ? 'selected' : '' }}>
                                {{ $tipe->nama_tipe }}
                                - Rp{{ number_format($tipe->biaya, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>

                    @error('tipe_keanggotaan_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-tombol">
                    <button type="submit" class="btn btn-utama">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('anggota.index') }}" class="btn btn-batal">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
