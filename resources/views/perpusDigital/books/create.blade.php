@extends('layouts.app')
@section('title', 'Tambah Buku')
@section('content')
<h2>Tambah Buku</h2>
<div class="panel form-buku">
    <form method="POST" action="{{ route('books.store') }}">
        @csrf
        
        @include('perpusDigital.books._form')
    </form>
</div>
@endsection
