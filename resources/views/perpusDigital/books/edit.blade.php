@extends('layouts.app')
@section('title', 'Edit Buku')
@section('content')
<h2>Edit Buku</h2>
<div class="panel form-buku">
    <form method="POST" action="{{ route('books.update', $book) }}">
        @csrf
        @method('PUT')
        @include('perpusDigital.books._form')
    </form>
</div>
@endsection
