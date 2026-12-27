@extends('layouts.app')
@section('title', 'Transaksi')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h3">Transaksi</h1>
    @if (auth()->user()->canManage())
        <a href="{{ route('transactions.create') }}" class="btn btn-primary">Tambah</a>
    @endif
</div>

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari..."></div>
    <div class="col-md-2">
        <select name="type" class="form-select">
            <option value="">Semua jenis</option>
            <option value="income" @selected(request('type') === 'income')>Pemasukan</option>
            <option value="expense" @selected(request('type') === 'expense')>Pengeluaran</option>
        </select>
    </div>
    <div class="col-md-2"><input type="date" name="from" value="{{ request('from') }}" class="form-control"></div>
    <div class="col-md-2"><input type="date" name="to" value="{{ request('to') }}" class="form-control"></div>
    <div class="col-md-3">
        <button class="btn btn-secondary">Filter</button>
        <a href="{{ route('transactions.index') }}" class="btn btn-link">Reset</a>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-striped bg-white">
        <thead>
            <tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th class="text-end">Jumlah</th><th>Oleh</th>
                @if (auth()->user()->canManage()) <th>Aksi</th> @endif</tr>
        </thead>
        <tbody>
        @forelse ($transactions as $transaction)
            <tr>
                <td>{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                <td>{{ $transaction->category->name }}</td>
                <td>{{ $transaction->description }}</td>
                <td class="text-end {{ $transaction->category->type === 'income' ? 'text-success' : 'text-danger' }}">
                    Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                </td>
                <td>{{ $transaction->user->name }}</td>
                @if (auth()->user()->canManage())
                <td class="text-nowrap">
                    <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" class="d-inline"
                          onsubmit="return confirm('Hapus transaksi ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="6" class="text-center">Tidak ada transaksi.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{ $transactions->links() }}
@endsection