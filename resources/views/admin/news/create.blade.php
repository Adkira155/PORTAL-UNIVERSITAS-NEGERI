@extends('layouts.admin')

@section('title', 'Tambah Berita — Universitas Negeri')

@section('content')
    <x-admin.page-header title="Tambah Berita" description="Isi data berita baru." />

    @include('admin.news._form', ['item' => null])
@endsection
