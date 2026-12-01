@extends('layouts.app')
@section('title', 'Daftar Buku')
@section('content')
@php $isAdmin = auth()->user()->role === 'admin'; @endphp
<div class="d-flex justify-content-between mb-3">
  <form class="d-flex" method="GET">
    <input class="form-control me-2" name="q" value="{{ $q }}" placeholder="Cari judul/pengarang/ISBN">
    <button class="btn btn-outline-primary">Cari</button>
  </form>
  @if($isAdmin)
    <a href="{{ route('books.create') }}" class="btn btn-primary">+ Tambah Buku</a>
  @endif
</div>
<div class="card shadow-sm"><div class="table-responsive">
  <table class="table table-striped mb-0">
    <thead class="table-dark"><tr>
      <th>#</th><th>ISBN</th><th>Judul</th><th>Pengarang</th><th>Kategori</th><th>Tahun</th>
      @if($isAdmin)<th>Aksi</th>@endif
    </tr></thead>
    <tbody>
    @forelse($books as $b)
      <tr>
        <td>{{ $books->firstItem() + $loop->index }}</td>
        <td>{{ $b->isbn }}</td><td>{{ $b->judul }}</td><td>{{ $b->pengarang }}</td>
        <td><span class="badge bg-info text-dark">{{ $b->kategori }}</span></td><td>{{ $b->tahun_terbit }}</td>
        @if($isAdmin)
        <td class="d-flex gap-1">
          <a href="{{ route('books.edit', $b) }}" class="btn btn-sm btn-warning">Edit</a>
          <form method="POST" action="{{ route('books.destroy', $b) }}" onsubmit="return confirm('Hapus buku ini?')">
            @csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
        </td>
        @endif
      </tr>
    @empty
      <tr><td colspan="7" class="text-center text-muted">Belum ada data</td></tr>
    @endforelse
    </tbody>
  </table></div></div>
<div class="mt-3">{{ $books->links('pagination::bootstrap-5') }}</div>
@endsection
