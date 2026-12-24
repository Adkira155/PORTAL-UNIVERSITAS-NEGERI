@extends('layouts.admin')

@section('title', 'Ubah Pengguna — Universitas Negeri')

@section('content')
    <x-admin.page-header title="Ubah Pengguna" description="Perbarui data akun pengguna." />

    @include('admin.users._form', ['item' => $item])
@endsection
