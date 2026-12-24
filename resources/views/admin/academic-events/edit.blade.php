@extends('layouts.admin')

@section('title', 'Ubah Kegiatan Kalender - Universitas Negeri')

@section('content')
    <x-admin.page-header title="Ubah Kegiatan Kalender" description="Perbarui data kegiatan kalender akademik." />

    @include('admin.academic-events._form', ['item' => $item])
@endsection
