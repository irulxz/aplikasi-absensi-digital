@extends('layouts.dashboard')

@section('title', 'Tambah Peserta Didik')
@section('page-title', 'Tambah Peserta Didik')
@section('page-subtitle', 'Pilih akun peserta yang sudah dibuat melalui Manajemen Pengguna, lalu lengkapi informasinya.')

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
        <form action="{{ route('admin.peserta.store') }}" method="POST">
            @csrf

            <div class="admin-form-section">
                <h3>Akun &amp; Informasi Peserta Didik</h3>
                <p>Hanya akun ber-role Peserta Didik yang belum memiliki data peserta yang ditampilkan.</p>
            </div>

            <div class="admin-form-grid">
                <div class="admin-form-group">
                    <label for="user_id">
                        Pilih Akun Peserta Didik <span style="color:#dc2626">*</span>
                    </label>

                    <select
                        id="user_id"
                        name="user_id"
                        class="{{ $errors->has('user_id') ? 'is-invalid' : '' }}"
                        required
                        {{ $users->isEmpty() ? 'disabled' : '' }}
                    >
                        <option value="">-- Pilih akun peserta --</option>

                        @foreach ($users as $user)
                            <option
                                value="{{ $user->id }}"
                                {{ old('user_id') == $user->id ? 'selected' : '' }}
                            >
                                {{ $user->nama }} — {{ $user->email }}
                            </option>
                        @endforeach
                    </select>

                    @error('user_id')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror

                    @if ($users->isEmpty())
                        <span class="admin-form-hint">
                            Belum ada akun peserta yang tersedia. Buat akun dengan role Peserta Didik
                            melalui menu Manajemen Pengguna terlebih dahulu.
                        </span>
                    @endif
                </div>

                <div class="admin-form-group">
                    <label for="nis">
                        NIS <span style="color:#dc2626">*</span>
                    </label>

                    <input
                        type="text"
                        id="nis"
                        name="nis"
                        value="{{ old('nis') }}"
                        class="{{ $errors->has('nis') ? 'is-invalid' : '' }}"
                        required
                        maxlength="255"
                        placeholder="Masukkan NIS"
                    >

                    @error('nis')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="program_paket">
                        Program Paket <span style="color:#dc2626">*</span>
                    </label>

                    <select
                        id="program_paket"
                        name="program_paket"
                        class="{{ $errors->has('program_paket') ? 'is-invalid' : '' }}"
                        required
                    >
                        <option value="">-- Pilih Program Paket --</option>
                        <option value="A" {{ old('program_paket') == 'A' ? 'selected' : '' }}>
                            Paket A (Setara SD)
                        </option>
                        <option value="B" {{ old('program_paket') == 'B' ? 'selected' : '' }}>
                            Paket B (Setara SMP)
                        </option>
                        <option value="C" {{ old('program_paket') == 'C' ? 'selected' : '' }}>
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
                    <label for="alamat">
                        Alamat <span style="color:#dc2626">*</span>
                    </label>

                    <textarea
                        id="alamat"
                        name="alamat"
                        rows="2"
                        class="{{ $errors->has('alamat') ? 'is-invalid' : '' }}"
                        required
                        placeholder="Masukkan alamat peserta didik"
                    >{{ old('alamat') }}</textarea>

                    @error('alamat')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="admin-form-footer">
                <button
                    type="submit"
                    class="admin-btn admin-btn-primary"
                    {{ $users->isEmpty() ? 'disabled' : '' }}
                >
                    Simpan Peserta Didik
                </button>

                <a href="{{ route('admin.peserta.index') }}" class="admin-btn admin-btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
