@extends('layout')
@section('title','Masuk - EcoReport')
@section('content')
<div class="card" style="max-width:420px;margin:60px auto">
    <h1>Masuk</h1>
    <p class="muted">Gunakan akun demo atau daftar sebagai warga.</p>
    @if($errors->any())<div class="alert" style="background:#fee2e2;color:#991b1b">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
        <label>Kata sandi<input type="password" name="password" required></label>
        <label style="font-weight:400"><input type="checkbox" name="remember" value="1" style="width:auto"> Ingat saya</label>
        <button class="btn" style="width:100%;margin-top:14px">Masuk</button>
    </form>
    <p><a href="{{ route('register') }}">Daftar akun warga</a></p>
    <p class="muted" style="font-size:13px">Demo petugas: officer@demo.local / password<br>Demo warga: citizen@demo.local / password</p>
</div>
@endsection
