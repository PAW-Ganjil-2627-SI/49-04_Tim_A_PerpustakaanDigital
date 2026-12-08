@php $b = $book ?? null; @endphp

<div class="field">
    <label for="isbn">ISBN</label>
    <input id="isbn" name="isbn" value="{{ old('isbn', $b->isbn ?? '') }}" required>
    @error('isbn')<div class="pesan">{{ $message }}</div>@enderror
</div>

<div class="field">
    <label for="judul">Judul</label>
    <input id="judul" name="judul" value="{{ old('judul', $b->judul ?? '') }}" required>
    @error('judul')<div class="pesan">{{ $message }}</div>@enderror
</div>

<div class="field">
    <label for="pengarang">Pengarang</label>
    <input id="pengarang" name="pengarang" value="{{ old('pengarang', $b->pengarang ?? '') }}" required>
    @error('pengarang')<div class="pesan">{{ $message }}</div>@enderror
</div>

<div class="form-grid">
    <div class="field">
        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori" required>
            @foreach($kategori as $k)
                <option value="{{ $k }}" @selected(old('kategori', $b->kategori ?? '') === $k)>{{ $k }}</option>
            @endforeach
        </select>
        @error('kategori')<div class="pesan">{{ $message }}</div>@enderror
    </div>

    <div class="field">
        <label for="tahun_terbit">Tahun Terbit</label>
        <input id="tahun_terbit" type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $b->tahun_terbit ?? '') }}" required>
        @error('tahun_terbit')<div class="pesan">{{ $message }}</div>@enderror
    </div>
</div>

<div class="form-aksi">
    <button type="submit" class="btn btn-utama">Simpan</button>
    <a href="{{ route('books.index') }}" class="btn btn-batal">Batal</a>
</div>
