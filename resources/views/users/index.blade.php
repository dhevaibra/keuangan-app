@extends('layouts.app')
@section('title', 'Pengguna')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h3">Pengguna</h1>
    <a href="{{ route('users.create') }}" class="btn btn-primary">Tambah</a>
</div>

<div class="table-responsive">
    <table class="table table-striped bg-white">
        <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead>
        <tbody>
        @foreach ($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ ucfirst($user->role) }}</td>
                <td class="text-nowrap">
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form method="POST" action="{{ route('users.destroy', $user) }}" class="d-inline"
                          onsubmit="return confirm('Hapus pengguna ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

{{ $users->links() }}
@endsection