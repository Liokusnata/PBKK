@extends('layout')
@section('title','Daftar - EcoReport')
@section('content')
<div class="card" style="max-width:420px;margin:40px auto">
    <h1>Daftar Warga</h1>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label>Nama<input name="name" value="{{ old('name') }}" required></label>
        @error('name')<div class="error">{{ $message }}</div>@enderror
        <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
        @error('email')<div class="error">{{ $message }}</div>@enderror
        <label>Kata sandi (minimal 8 karakter)<input type="password" name="password" required></label>
        @error('password')<div class="error">{{ $message }}</div>@enderror
        <label>Konfirmasi kata sandi<input type="password" name="password_confirmation" required></label>
        <button class="btn" style="width:100%;margin-top:14px">Daftar</button>
    </form>
    <p><a href="{{ route('login') }}">Sudah punya akun? Masuk</a></p>
</div>
@endsection
