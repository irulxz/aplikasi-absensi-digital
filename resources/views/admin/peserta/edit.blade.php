@extends('layouts.dashboard')

@section('title', 'Edit Peserta Didik')
@section('page-title', 'Edit Peserta Didik')
@section('page-subtitle', 'Perbarui identitas dan informasi akun peserta didik.')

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
        <form action="{{ route('admin.peserta.update', $pesertaDidik->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="admin-form-section">
                <h3>Informasi Peserta Didik</h3>
                <p>Perbarui identitas, program paket, dan alamat peserta didik.</p>
            </div>

            <div class="admin-form-grid">
                <div class="admin-form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama', $pesertaDidik->nama) }}"
                        class="{{ $errors->has('nama') ? 'is-invalid' : '' }}"
                        required
                        maxlength="255"
                    >
                    @error('nama')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="nis">NIS</label>
                    <input
                        type="text"
                        id="nis"
                        name="nis"
                        value="{{ old('nis', $pesertaDidik->nis) }}"
                        class="{{ $errors->has('nis') ? 'is-invalid' : '' }}"
                        required
                        maxlength="255"
                    >
                    @error('nis')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="program_paket">Program Paket</label>
                    <select
                        id="program_paket"
                        name="program_paket"
                        class="{{ $errors->has('program_paket') ? 'is-invalid' : '' }}"
                        required
                    >
                        <option value="">-- Pilih Program Paket --</option>
                        <option value="A" {{ old('program_paket', $pesertaDidik->program_paket) == 'A' ? 'selected' : '' }}>
                            Paket A (Setara SD)
                        </option>
                        <option value="B" {{ old('program_paket', $pesertaDidik->program_paket) == 'B' ? 'selected' : '' }}>
                            Paket B (Setara SMP)
                        </option>
                        <option value="C" {{ old('program_paket', $pesertaDidik->program_paket) == 'C' ? 'selected' : '' }}>
                            Paket C (Setara SMA)
                        </option>
                    </select>
                    <span class="admin-form-hint">
                        Pilih program kesetaraan yang diikuti peserta didik.
                    </span>
                    @error('program_paket')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="alamat">Alamat</label>
                    <textarea
                        id="alamat"
                        name="alamat"
                        rows="2"
                        class="{{ $errors->has('alamat') ? 'is-invalid' : '' }}"
                        required
                    >{{ old('alamat', $pesertaDidik->alamat) }}</textarea>
                    @error('alamat')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="admin-form-section">
                <h3>Informasi Akun Login</h3>
                <p>Email digunakan untuk login. Kosongkan password jika tidak ingin mengubahnya.</p>
            </div>

            <div class="admin-form-grid">
                <div class="admin-form-group full-width">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $pesertaDidik->user?->email) }}"
                        class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                        required
                        maxlength="255"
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
                        Kosongkan jika password tidak ingin diubah.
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
            </div>

            <div class="admin-form-footer">
                <button type="submit" class="admin-btn admin-btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.peserta.index') }}" class="admin-btn admin-btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
