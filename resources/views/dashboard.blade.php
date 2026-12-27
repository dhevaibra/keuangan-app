@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="h3">Dashboard</h1>
    <p>Halo, {{ auth()->user()->name }}!</p>
@endsection