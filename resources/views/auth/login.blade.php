@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<form method="POST" action="{{ route('login') }}" class="card form-narrow">
    @csrf
    <h1 style="font-size:2rem">Masuk</h1>
    <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
    </div>
    <div class="field">
        <label for="password">Kata sandi</label>
        <input id="password" type="password" name="password" required>
    </div>
    <div class="field">
        <label><input type="checkbox" name="remember" value="1" style="width:auto"> Ingat saya</label>
    </div>
    <button class="btn" type="submit">Masuk</button>
    <p class="meta">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
</form>
@endsection
