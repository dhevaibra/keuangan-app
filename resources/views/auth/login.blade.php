@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="mx-auto" style="max-width: 420px">
    <h1 class="h3 mb-4 text-center">Login</h1>

    @error('email')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label for="email" class="form-label">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control mb-3" required>

        <label for="password" class="form-label">Password</label>
        <input id="password" type="password" name="password" class="form-control mb-3" required>

        <button class="btn btn-primary w-100">Masuk</button>
    </form>
</div>
@endsection