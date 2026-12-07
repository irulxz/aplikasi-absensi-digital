@php
    $isEdit = isset($jadwal);
@endphp

<div class="admin-form-page">
    @if ($errors->any())
        <div class="admin-form-alert" role="alert">
            <strong>Jadwal belum dapat disimpan.</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="admin-form-alert" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="admin-form-card">
        <div class="admin-form-section">
            <h3>Informasi Jadwal</h3>
            <p>{{ $subheading }}</p>
        </div>

        <form action="{{ $action }}" method="POST">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="admin-form-grid">
                <div class="admin-form-group">
                    <label for="mata_pelajaran_id">Mata Pelajaran</label>

                    <select
                        name="mata_pelajaran_id"
                        id="mata_pelajaran_id"
                        class="{{ $errors->has('mata_pelajaran_id') ? 'is-invalid' : '' }}"
                        required
                    >
                        <option value="">Pilih mata pelajaran</option>

                        @foreach ($mataPelajarans as $mataPelajaran)
                            <option
                                value="{{ $mataPelajaran->id }}"
                                @selected(old('mata_pelajaran_id', $jadwal->mata_pelajaran_id ?? null) == $mataPelajaran->id)
                            >
                                {{ $mataPelajaran->nama }}
                            </option>
                        @endforeach
                    </select>

                    @error('mata_pelajaran_id')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="tutor_id">Tutor Pengajar</label>

                    <select
                        name="tutor_id"
                        id="tutor_id"
                        class="{{ $errors->has('tutor_id') ? 'is-invalid' : '' }}"
                        required
                    >
                        <option value="">Pilih tutor</option>

                        @foreach ($tutors as $tutor)
                            <option
                                value="{{ $tutor->id }}"
                                @selected(old('tutor_id', $jadwal->tutor_id ?? null) == $tutor->id)
                            >
                                {{ $tutor->nama }}
                            </option>
                        @endforeach
                    </select>

                    @error('tutor_id')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="program_paket">Program Paket</label>

                    <select
                        name="program_paket"
                        id="program_paket"
                        class="{{ $errors->has('program_paket') ? 'is-invalid' : '' }}"
                        required
                    >
                        <option value="">Pilih program paket</option>

                        @foreach (['A', 'B', 'C'] as $paket)
                            <option
                                value="{{ $paket }}"
                                @selected(old('program_paket', $jadwal->program_paket ?? null) == $paket)
                            >
                                Paket {{ $paket }}
                            </option>
                        @endforeach
                    </select>

                    @error('program_paket')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="hari">Hari Pembelajaran</label>

                    <select
                        name="hari"
                        id="hari"
                        class="{{ $errors->has('hari') ? 'is-invalid' : '' }}"
                        required
                    >
                        <option value="">Pilih hari</option>

                        @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                            <option
                                value="{{ $hari }}"
                                @selected(old('hari', $jadwal->hari ?? null) == $hari)
                            >
                                {{ $hari }}
                            </option>
                        @endforeach
                    </select>

                    @error('hari')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="jam_mulai">Jam Mulai</label>

                    <input
                        type="time"
                        name="jam_mulai"
                        id="jam_mulai"
                        value="{{ old('jam_mulai', $isEdit ? substr((string) $jadwal->jam_mulai, 0, 5) : '') }}"
                        class="{{ $errors->has('jam_mulai') ? 'is-invalid' : '' }}"
                        required
                    >

                    @error('jam_mulai')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="jam_selesai">Jam Selesai</label>

                    <input
                        type="time"
                        name="jam_selesai"
                        id="jam_selesai"
                        value="{{ old('jam_selesai', $isEdit ? substr((string) $jadwal->jam_selesai, 0, 5) : '') }}"
                        class="{{ $errors->has('jam_selesai') ? 'is-invalid' : '' }}"
                        required
                    >

                    @error('jam_selesai')
                        <span class="admin-field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="admin-form-footer">
                <button type="submit" class="admin-btn admin-btn-primary">
                    {{ $submitLabel }}
                </button>

                <a href="{{ route('admin.kelas.index') }}" class="admin-btn admin-btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
