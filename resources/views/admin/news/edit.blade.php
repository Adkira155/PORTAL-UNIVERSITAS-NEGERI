@extends('layouts.admin')

@section('title', 'Ubah Berita — Universitas Negeri')

@section('content')
    <x-admin.page-header title="Ubah Berita" description="Perbarui data berita." />

    @include('admin.news._form', ['item' => $item])
@endsection
