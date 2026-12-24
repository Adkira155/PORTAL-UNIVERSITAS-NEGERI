@extends('layouts.admin')

@section('title', 'Tambah Program Studi — Universitas Negeri')

@section('content')
    <x-admin.page-header title="Tambah Program Studi" description="Isi data program studi baru." />

    @include('admin.study-programs._form', ['item' => null])
@endsection
