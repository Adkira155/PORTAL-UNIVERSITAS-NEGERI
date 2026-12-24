@extends('layouts.admin')

@section('title', 'Tambah Halaman — Universitas Negeri')

@section('content')
    <x-admin.page-header title="Tambah Halaman" description="Isi data halaman statis baru." />

    @include('admin.pages._form', ['item' => null])
@endsection
