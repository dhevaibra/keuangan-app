@csrf
@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error) <div>{{ $error }}</div> @endforeach
    </div>
@endif

<label class="form-label">Nama</label>
<input name="name" class="form-control mb-3" value="{{ old('name', $user->name) }}">

<label class="form-label">Email</label>
<input type="email" name="email" class="form-control mb-3" value="{{ old('email', $user->email) }}">

<label class="form-label">Role</label>
<select name="role" class="form-select mb-3">
    @foreach (['admin', 'finance', 'viewer'] as $role)
        <option value="{{ $role }}" @selected(old('role', $user->role ?? 'viewer') === $role)>{{ ucfirst($role) }}</option>
    @endforeach
</select>

<label class="form-label">Password {{ $user->exists ? '(kosongkan jika tidak diubah)' : '' }}</label>
<input type="password" name="password" class="form-control mb-3">

<label class="form-label">Ulangi password</label>
<input type="password" name="password_confirmation" class="form-control mb-3">

<button class="btn btn-primary">Simpan</button>
<a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>