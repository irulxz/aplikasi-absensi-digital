@extends('layouts.dashboard')

@section('title', 'Edit Kelas dan Jadwal')
@section('page-title', 'Edit Kelas dan Jadwal')
@section('page-subtitle', 'Perbarui informasi jadwal pembelajaran, tutor, dan program paket.')

@section('content')
    @include('admin.kelas._form', [
        'heading' => 'Edit Kelas dan Jadwal',
        'subheading' => 'Perbarui informasi mata pelajaran, tutor pengajar, program paket, dan waktu pembelajaran.',
        'action' => route('admin.kelas.update', $jadwal->id),
        'submitLabel' => 'Simpan Perubahan',
        'jadwal' => $jadwal,
    ])
@endsection
