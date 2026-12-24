@extends('layouts.admin')

@section('title', 'Ubah Fasilitas — Universitas Negeri')

@section('content')
    <x-admin.page-header title="Ubah Fasilitas" description="Perbarui data fasilitas." />

    @include('admin.facilities._form', ['item' => $item])
@endsection
