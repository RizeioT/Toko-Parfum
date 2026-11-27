@extends('errors.shell')

@section('title', 'Sesi habis')
@section('code', '419')
@section('heading', 'Sesi habis')
@section('message', 'Halaman ini terlalu lama terbuka, jadi formnya sudah kedaluwarsa. Kembali ke halaman sebelumnya, muat ulang, lalu kirim lagi.')
@section('level', '34%')
@section('art')
    @include('partials.icon', ['name' => 'clock'])
@endsection
