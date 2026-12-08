@extends('layouts.app')
@section('title', 'Katalog dan Buku')
@section('content')
@php $isAdmin = auth()->user()->role === 'admin'; @endphp

<div class="bar-atas">
    <h2>Daftar Buku</h2>
    @if($isAdmin)
        <a href="{{ route('books.create') }}" class="btn btn-utama">+ Tambah Buku</a>
    @endif
</div>

<form class="cari" method="GET" action="{{ route('books.index') }}">
    <input name="q" value="{{ $q }}" placeholder="Cari judul / pengarang / ISBN">
    <button type="submit" class="btn btn-utama">Cari</button>
    @if($q)
        <a href="{{ route('books.index') }}" class="btn btn-batal">Reset</a>
    @endif
</form>

<div class="panel">
    <div class="tabel-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>ISBN</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Kategori</th>
                    <th>Tahun</th>
                    @if($isAdmin)<th>Aksi</th>@endif
                </tr>
            </thead>
            <tbody>
                @forelse($books as $b)
                    <tr>
                        <td>{{ $books->firstItem() + $loop->index }}</td>
                        <td>{{ $b->isbn }}</td>
                        <td>{{ $b->judul }}</td>
                        <td>{{ $b->pengarang }}</td>
                        <td><span class="badge">{{ $b->kategori }}</span></td>
                        <td>{{ $b->tahun_terbit }}</td>
                        @if($isAdmin)
                            <td>
                                <div class="aksi">
                                    <a href="{{ route('books.edit', $b) }}" class="btn btn-ubah">Edit</a>
                                    <form method="POST" action="{{ route('books.destroy', $b) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-hapus">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $isAdmin ? 7 : 6 }}" class="kosong">Belum ada data buku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($books->hasPages())
        <div class="halaman">
            <a href="{{ $books->previousPageUrl() ?? '#' }}" class="btn btn-batal" @if($books->onFirstPage()) aria-disabled="true" @endif>&laquo; Sebelumnya</a>
            <span>Halaman {{ $books->currentPage() }} dari {{ $books->lastPage() }}</span>
            <a href="{{ $books->nextPageUrl() ?? '#' }}" class="btn btn-batal" @if(! $books->hasMorePages()) aria-disabled="true" @endif>Berikutnya &raquo;</a>
        </div>
    @endif
</div>
@endsection
