@extends('layouts.admin')

@section('title', 'Ubah Pengumuman — Universitas Negeri')

@section('content')
    <x-admin.page-header title="Ubah Pengumuman" description="Perbarui data pengumuman." />

    @include('admin.announcements._form', ['item' => $item])
@endsection
