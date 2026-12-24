@extends('layouts.admin')

@section('title', 'Ubah Halaman — Universitas Negeri')

@section('content')
    <x-admin.page-header title="Ubah Halaman" description="Perbarui data halaman statis." />

    @include('admin.pages._form', ['item' => $item])
@endsection
