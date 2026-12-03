@php $editing = isset($user); @endphp

<div class="form-row">
    <div class="field">
        <label for="name">Nama Lengkap</label>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" required>
        @error('name') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
        @error('email') <div class="error-text">{{ $message }}</div> @enderror
    </div>
</div>

<div class="field">
    <label for="role">Role</label>
    <select id="role" name="role" required>
        <option value="buyer" @selected(old('role', $user->role ?? 'buyer') === 'buyer')>Pembeli</option>
        <option value="admin" @selected(old('role', $user->role ?? '') === 'admin')>Admin</option>
    </select>
    <div class="hint">Admin dapat mengakses dashboard. Pembeli hanya bisa berbelanja.</div>
    @error('role') <div class="error-text">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="field">
        <label for="password">Password {{ $editing ? '(opsional)' : '' }}</label>
        <input type="password" id="password" name="password" {{ $editing ? '' : 'required' }} autocomplete="new-password">
        @if ($editing)
            <div class="hint">Kosongkan jika tidak ingin mengganti password.</div>
        @endif
        @error('password') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="password_confirmation">Konfirmasi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" {{ $editing ? '' : 'required' }} autocomplete="new-password">
    </div>
</div>