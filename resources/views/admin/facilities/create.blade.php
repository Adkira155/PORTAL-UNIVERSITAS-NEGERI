@extends('layouts.admin')

@section('title', 'Tambah Fasilitas — Universitas Negeri')

@section('content')
    <x-admin.page-header title="Tambah Fasilitas" description="Isi data fasilitas baru." />

    @include('admin.facilities._form', ['item' => null])
@endsection
