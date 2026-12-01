@extends('layouts.app')
@section('title', 'Tambah Buku')
@section('content')
<div class="card shadow-sm mx-auto" style="max-width:700px">
  <div class="card-header fw-bold">Tambah Buku</div>
  <div class="card-body">
    <form method="POST" action="{{ route('books.store') }}">@csrf
      @include('books._form')
    </form>
  </div>
</div>
@endsection
