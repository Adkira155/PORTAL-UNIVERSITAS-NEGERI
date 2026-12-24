@extends('layouts.admin')

@section('title', 'Ubah Program Studi — Universitas Negeri')

@section('content')
    <x-admin.page-header title="Ubah Program Studi" description="Perbarui data program studi." />

    @include('admin.study-programs._form', ['item' => $item])
@endsection
