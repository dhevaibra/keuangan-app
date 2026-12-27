@csrf
@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error) <div>{{ $error }}</div> @endforeach
    </div>
@endif

<label class="form-label">Tanggal</label>
<input type="date" name="transaction_date" class="form-control mb-3"
       value="{{ old('transaction_date', $transaction->transaction_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}">

<label class="form-label">Kategori</label>
<select name="category_id" class="form-select mb-3">
    <option value="">Pilih kategori</option>
    @foreach ($categories->groupBy('type') as $type => $items)
        <optgroup label="{{ $type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}">
            @foreach ($items as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $transaction->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </optgroup>
    @endforeach
</select>

<label class="form-label">Jumlah (Rp)</label>
<input type="number" step="0.01" name="amount" class="form-control mb-3" value="{{ old('amount', $transaction->amount) }}">

<label class="form-label">Keterangan</label>
<input name="description" class="form-control mb-3" value="{{ old('description', $transaction->description) }}">

<button class="btn btn-primary">Simpan</button>
<a href="{{ route('transactions.index') }}" class="btn btn-secondary">Batal</a>