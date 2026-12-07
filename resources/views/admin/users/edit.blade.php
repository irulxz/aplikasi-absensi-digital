@extends('layouts.dashboard')

@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')
@section('page-subtitle', 'Perbarui informasi akun, role akses, atau password pengguna.')

@section('content')
<div class="admin-form-page">
    @if ($errors->any())
        <div class="admin-form-alert" role="alert">
            <strong>Periksa kembali input kamu:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="admin-form-card">
        <div class="admin-form-section">
            <h3>Ubah Data Pengguna</h3>
            <p>Perbarui identitas akun atau ubah role akses pengguna.</p>
        </div>

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="admin-form-grid">
                <div class="admin-form-group">
                    <label for="nama">Nama</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama', $user->nama) }}"
                        class="{{ $errors->has('nama') ? 'is-invalid' : '' }}"
                        required
                    >
                    @error('nama')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                        required
                    >
                    @error('email')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="password">Password Baru (Opsional)</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                        placeholder="Kosongkan jika tidak diubah"
                        minlength="8"
                        autocomplete="new-password"
                    >
                    <span class="admin-form-hint">
                        Kosongkan jika tidak ingin mengubah password.
                    </span>
                    @error('password')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru"
                        minlength="8"
                        autocomplete="new-password"
                    >
                </div>

                <div class="admin-form-group full-width">
                    <label for="role">Role</label>
                    <select
                        id="role"
                        name="role"
                        class="{{ $errors->has('role') ? 'is-invalid' : '' }}"
                        required
                    >
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>
                            Admin
                        </option>
                        <option value="tutor" @selected(old('role', $user->role) === 'tutor')>
                            Tutor
                        </option>
                        <option value="peserta_didik" @selected(old('role', $user->role) === 'peserta_didik')>
                            Peserta Didik
                        </option>
                    </select>
                    @error('role')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="admin-form-footer">
                <button type="submit" class="admin-btn admin-btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.users.index') }}" class="admin-btn admin-btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
