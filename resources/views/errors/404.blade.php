@extends('errors.shell')

@section('title', 'Halaman tidak ditemukan')
@section('code', '404')
@section('heading', 'Halaman tidak ditemukan')
@section('message', 'Alamat yang kamu buka tidak ada, atau produknya sudah dihapus. Coba cari lagi dari katalog.')
@section('level', '0%')
@section('art')
    @include('partials.icon', ['name' => 'search'])
@endsection
