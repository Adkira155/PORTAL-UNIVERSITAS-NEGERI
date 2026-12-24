@extends('layouts.admin')

@section('title', 'Tambah Pengumuman — Universitas Negeri')

@section('content')
    <x-admin.page-header title="Tambah Pengumuman" description="Isi data pengumuman baru." />

    @include('admin.announcements._form', ['item' => null])
@endsection
