@extends('layouts.app')
@section('title', 'Tambah Transaksi')

@section('content')
<h1 class="h3">Tambah Transaksi</h1>
<form method="POST" action="{{ route('transactions.store') }}">
    @include('transactions.form')
</form>
@endsection