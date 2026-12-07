@extends('layouts.dashboard')

@section('title', 'Tambah Tutor')
@section('page-title', 'Tambah Tutor')
@section('page-subtitle', 'Pilih akun yang sudah dibuat melalui Manajemen Pengguna, lalu lengkapi data tutornya.')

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
        <form action="{{ route('admin.tutor.store') }}" method="POST">
            @csrf

            <div class="admin-form-section">
                <h3>Akun &amp; Informasi Tutor</h3>
                <p>Hanya akun ber-role Tutor yang belum memiliki data tutor yang ditampilkan.</p>
            </div>

            <div class="admin-form-grid">
                <div class="admin-form-group">
                    <label for="user_id">
                        Pilih Akun Tutor <span style="color:#dc2626">*</span>
                    </label>

                    <select
                        id="user_id"
                        name="user_id"
                        class="{{ $errors->has('user_id') ? 'is-invalid' : '' }}"
                        required
                        {{ $users->isEmpty() ? 'disabled' : '' }}
                    >
                        <option value="">-- Pilih akun Tutor --</option>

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
                            Belum ada akun Tutor yang tersedia. Buat akun dengan role Tutor
                            melalui menu Manajemen Pengguna terlebih dahulu.
                        </span>
                    @endif
                </div>

                <div class="admin-form-group">
                    <label for="nip">
                        NIP <span style="color:#dc2626">*</span>
                    </label>

                    <input
                        type="text"
                        id="nip"
                        name="nip"
                        value="{{ old('nip') }}"
                        class="{{ $errors->has('nip') ? 'is-invalid' : '' }}"
                        placeholder="Masukkan NIP"
                        required
                    >

                    @error('nip')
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
                    Simpan Tutor
                </button>

                <a href="{{ route('admin.tutor.index') }}" class="admin-btn admin-btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
