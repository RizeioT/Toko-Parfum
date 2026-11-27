@php
    // Laravel mengirim lama tunggu (detik) lewat header Retry-After pada pembatasan permintaan.
    $wait = (int) ($exception->getHeaders()['Retry-After'] ?? 0);
    $message = 'Kamu terlalu sering mencoba dalam waktu singkat. '
        . ($wait > 0 ? "Coba lagi dalam {$wait} detik." : 'Tunggu sebentar lalu coba lagi.');
@endphp
@extends('errors.shell')

@section('title', 'Terlalu banyak percobaan')
@section('code', '429')
@section('heading', 'Terlalu banyak percobaan')
@section('message', $message)
@section('level', '82%')
@section('art')
    @include('partials.icon', ['name' => 'hourglass'])
@endsection
