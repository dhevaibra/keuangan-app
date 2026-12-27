@extends('layouts.app')
@section('title', 'Edit Pengguna')

@section('content')
<h1 class="h3">Edit Pengguna</h1>
<form method="POST" action="{{ route('users.update', $user) }}">
    @method('PUT')
    @include('users.form')
</form>
@endsection