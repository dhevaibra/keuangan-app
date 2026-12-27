@csrf
<label for="name" class="form-label">Nama</label>
<input id="name" name="name" value="{{ old('name', $category->name) }}"
       class="form-control @error('name') is-invalid @enderror">
@error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror

<label for="type" class="form-label mt-3">Jenis</label>
<select id="type" name="type" class="form-select @error('type') is-invalid @enderror">
    <option value="income" @selected(old('type', $category->type) === 'income')>Pemasukan</option>
    <option value="expense" @selected(old('type', $category->type) === 'expense')>Pengeluaran</option>
</select>
@error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror

<button class="btn btn-primary mt-3">Simpan</button>
<a href="{{ route('categories.index') }}" class="btn btn-secondary mt-3">Batal</a>