@extends('layouts.app')
@section('title', 'Kategori')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h3">Kategori</h1>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">Tambah</a>
</div>

<div class="table-responsive">
    <table class="table table-striped bg-white">
        <thead><tr><th>Nama</th><th>Jenis</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}</td>
                <td>
                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form method="POST" action="{{ route('categories.destroy', $category) }}" class="d-inline"
                          onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3" class="text-center">Belum ada kategori.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{ $categories->links() }}
@endsection