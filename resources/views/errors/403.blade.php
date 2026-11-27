@extends('errors.shell')

@section('title', 'Akses ditolak')
@section('code', '403')
@section('heading', 'Halaman ini tidak bisa kamu buka')
@section('message', ($exception->getMessage() ?: 'Kamu tidak punya izin untuk membuka halaman ini.'))
@section('level', '62%')
@section('art')
    @include('partials.icon', ['name' => 'lock'])
@endsection
