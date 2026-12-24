@extends('layouts.admin')

@section('title', 'Tambah Kegiatan Kalender - Universitas Negeri')

@section('content')
    <x-admin.page-header title="Tambah Kegiatan Kalender" description="Isi data kegiatan kalender akademik baru." />

    @include('admin.academic-events._form', ['item' => null])
@endsection
