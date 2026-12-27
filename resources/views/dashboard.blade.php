@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<style>
    .panel { background: #fff; border: 1px solid #dee2e6; border-radius: 6px; }
    .angka { font-variant-numeric: tabular-nums; }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-0">Dashboard</h1>
        <small class="text-muted">
            Per {{ now()->locale('id')->translatedFormat('d F Y') }}
        </small>
    </div>
    @if (auth()->user()->canManage())
        <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm">
            Tambah transaksi
        </a>
    @endif
</div>

{{-- Ringkasan sepanjang waktu --}}
<div class="panel mb-3">
    <div class="row g-0 angka">
        <div class="col-md-4 p-3">
            <div class="small text-muted">Saldo</div>
            <div class="fs-3 fw-semibold">Rp {{ number_format($balance, 0, ',', '.') }}</div>
        </div>
        <div class="col-md-4 p-3 border-start">
            <div class="small text-muted">Total pemasukan</div>
            <div class="fs-5 text-success">Rp {{ number_format($income, 0, ',', '.') }}</div>
        </div>
        <div class="col-md-4 p-3 border-start">
            <div class="small text-muted">Total pengeluaran</div>
            <div class="fs-5 text-danger">Rp {{ number_format($expense, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="panel p-3 h-100">
            <h2 class="h6 mb-3">Arus kas 6 bulan terakhir</h2>
            <div style="height: 300px">
                <canvas id="chart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel h-100">
            <div class="d-flex justify-content-between p-3 border-bottom">
                <h2 class="h6 mb-0">Transaksi terbaru</h2>
                <a href="{{ route('transactions.index') }}" class="small">Lihat semua</a>
            </div>

            @forelse ($latest as $t)
                <div class="d-flex justify-content-between gap-3 px-3 py-2 border-bottom">
                    <div>
                        <div>{{ $t->description ?: $t->category->name }}</div>
                        <small class="text-muted">
                            {{ $t->category->name }}, {{ $t->transaction_date->format('d/m/Y') }}
                        </small>
                    </div>
                    <div class="angka text-nowrap {{ $t->category->type === 'income' ? 'text-success' : 'text-danger' }}">
                        {{ $t->category->type === 'income' ? '+' : '-' }}
                        Rp {{ number_format($t->amount, 0, ',', '.') }}
                    </div>
                </div>
            @empty
                <div class="p-3 text-muted">Belum ada transaksi.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
    const rupiah = (nilai) => 'Rp ' + Number(nilai).toLocaleString('id-ID');

    new Chart(document.getElementById('chart'), {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [
                { label: 'Pemasukan', data: @json($incomeData), backgroundColor: '#198754' },
                { label: 'Pengeluaran', data: @json($expenseData), backgroundColor: '#dc3545' }
            ]
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, ticks: { callback: rupiah } }
            },
            plugins: {
                legend: { position: 'bottom' },
                tooltip: { callbacks: { label: (c) => c.dataset.label + ': ' + rupiah(c.raw) } }
            }
        }
    });
</script>
@endpush