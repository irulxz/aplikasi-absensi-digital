@extends('layouts.dashboard')

@section('title', 'Tambah Pengguna')
@section('page-title', 'Tambah Pengguna')
@section('page-subtitle', 'Buat akun baru untuk admin, tutor, atau peserta didik.')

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
            <h3>Formulir Pengguna Baru</h3>
            <p>Lengkapi identitas akun, role akses, dan password login.</p>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="admin-form-grid">
                <div class="admin-form-group">
                    <label for="nama">Nama</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        class="{{ $errors->has('nama') ? 'is-invalid' : '' }}"
                        placeholder="Masukkan nama lengkap"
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
                        value="{{ old('email') }}"
                        class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                        placeholder="contoh@email.com"
                        required
                    >
                    @error('email')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        required
                    >
                    @error('password')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        minlength="8"
                        required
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
                        <option value="">-- Pilih Role --</option>
                        <option value="admin" @selected(old('role') === 'admin')>
                            Admin
                        </option>
                        <option value="tutor" @selected(old('role') === 'tutor')>
                            Tutor
                        </option>
                        <option value="peserta_didik" @selected(old('role') === 'peserta_didik')>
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
                    Simpan Pengguna
                </button>

                <a href="{{ route('admin.users.index') }}" class="admin-btn admin-btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
