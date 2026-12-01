@extends('layouts.app')
@section('title', 'Edit Buku')
@section('content')
<div class="card shadow-sm mx-auto" style="max-width:700px">
  <div class="card-header fw-bold">Edit Buku</div>
  <div class="card-body">
    <form method="POST" action="{{ route('books.update', $book) }}">@csrf @method('PUT')
      @include('books._form')
    </form>
  </div>
</div>
@endsection
