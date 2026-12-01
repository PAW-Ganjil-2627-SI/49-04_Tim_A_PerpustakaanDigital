@php $b = $book ?? null; @endphp
<div class="mb-3"><label class="form-label">ISBN</label>
  <input name="isbn" value="{{ old('isbn', $b->isbn ?? '') }}" class="form-control @error('isbn') is-invalid @enderror" required>
  @error('isbn')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label">Judul</label>
  <input name="judul" value="{{ old('judul', $b->judul ?? '') }}" class="form-control @error('judul') is-invalid @enderror" required>
  @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label">Pengarang</label>
  <input name="pengarang" value="{{ old('pengarang', $b->pengarang ?? '') }}" class="form-control @error('pengarang') is-invalid @enderror" required>
  @error('pengarang')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="row">
  <div class="col-md-6 mb-3"><label class="form-label">Kategori</label>
    <select name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
      @foreach($kategori as $k)
        <option value="{{ $k }}" @selected(old('kategori', $b->kategori ?? '') === $k)>{{ $k }}</option>
      @endforeach
    </select>
    @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
  <div class="col-md-6 mb-3"><label class="form-label">Tahun Terbit</label>
    <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $b->tahun_terbit ?? '') }}" class="form-control @error('tahun_terbit') is-invalid @enderror" required>
    @error('tahun_terbit')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
</div>
<button class="btn btn-primary">Simpan</button>
<a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
