@extends('layouts.admin')

@section('title', 'Tambah Pengguna — Universitas Negeri')

@section('content')
    <x-admin.page-header title="Tambah Pengguna" description="Buat akun admin atau editor baru." />

    @include('admin.users._form', ['item' => null])
@endsection
