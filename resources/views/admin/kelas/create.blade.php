@extends('layouts.dashboard')

@section('title', 'Tambah Kelas dan Jadwal')
@section('page-title', 'Tambah Kelas dan Jadwal')
@section('page-subtitle', 'Tambahkan jadwal pembelajaran baru beserta tutor dan program paket.')

@section('content')
    @include('admin.kelas._form', [
        'heading' => 'Tambah Kelas dan Jadwal',
        'subheading' => 'Masukkan informasi mata pelajaran, tutor pengajar, program paket, dan waktu pembelajaran.',
        'action' => route('admin.kelas.store'),
        'submitLabel' => 'Simpan Jadwal',
    ])
@endsection
