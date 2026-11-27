@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<form method="POST" action="{{ route('register') }}" class="card form-narrow">
    @csrf
    <h1 style="font-size:2rem">Buat akun</h1>
    <div class="field">
        <label for="name">Nama</label>
        <input id="name" name="name" value="{{ old('name') }}" required autofocus>
    </div>
    <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>
    </div>
    <div class="field">
        <label for="password">Kata sandi</label>
        <input id="password" type="password" name="password" required>
        <div class="hint">Minimal 8 karakter.</div>
    </div>
    <div class="field">
        <label for="password_confirmation">Ulangi kata sandi</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required>
    </div>
    <button class="btn" type="submit">Daftar</button>
    <p class="meta">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</form>
@endsection
