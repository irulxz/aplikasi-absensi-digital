@extends('layouts.dashboard')

@section('title', 'Edit Data Tutor')
@section('page-title', 'Edit Data Tutor')
@section('page-subtitle', 'Perbarui informasi tutor dan akun terkait.')

@section('content')
<div class="admin-form-page">
    @if ($errors->any())
        <div class="admin-form-alert" role="alert">
            <strong>Periksa kembali isian berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="admin-form-card">
        <form action="{{ route('admin.tutor.update', $tutor->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="admin-form-section">
                <h3>Informasi Tutor</h3>
                <p>Perbarui identitas tutor.</p>
            </div>

            <div class="admin-form-grid">
                <div class="admin-form-group">
                    <label for="nip">NIP <span style="color:#dc2626">*</span></label>
                    <input
                        type="text"
                        id="nip"
                        name="nip"
                        value="{{ old('nip', $tutor->nip) }}"
                        class="{{ $errors->has('nip') ? 'is-invalid' : '' }}"
                        required
                    >
                    @error('nip')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="nama">Nama Lengkap <span style="color:#dc2626">*</span></label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama', $tutor->nama) }}"
                        class="{{ $errors->has('nama') ? 'is-invalid' : '' }}"
                        required
                    >
                    @error('nama')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="admin-form-section">
                <h3>Akun Login &amp; Ganti Password</h3>
                <p>Email digunakan sebagai identitas login tutor. Kosongkan password jika tidak ingin mengubahnya.</p>
            </div>

            <div class="admin-form-grid">
                <div class="admin-form-group full-width">
                    <label for="email">Email <span style="color:#dc2626">*</span></label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $tutor->user->email ?? '') }}"
                        class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                        required
                    >
                    @error('email')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="password">Password Baru</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                        placeholder="Kosongkan jika tidak diubah"
                        minlength="8"
                        autocomplete="new-password"
                    >
                    <span class="admin-form-hint">Minimal 8 karakter jika ingin mengganti password.</span>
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
            </div>

            <div class="admin-form-footer">
                <button type="submit" class="admin-btn admin-btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.tutor.index') }}" class="admin-btn admin-btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
