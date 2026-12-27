@extends('layouts.app')
@section('title', 'Tambah Pengguna')

@section('content')
<h1 class="h3">Tambah Pengguna</h1>
<form method="POST" action="{{ route('users.store') }}">
    @include('users.form')
</form>
@endsection