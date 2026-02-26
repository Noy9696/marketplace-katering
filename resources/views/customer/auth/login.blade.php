@extends('layouts.app')

@section('title', 'Login Kantor / Customer')

@section('content')
<div style="max-width:400px; margin:0 auto;">
    <div class="card">
        <h2 style="margin-bottom:20px;">Login Kantor / Customer</h2>
        <form method="POST" action="{{ route('customer.login.post') }}">
            @csrf
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Login</button>
        </form>
        <p style="margin-top:15px; text-align:center;">Belum punya akun? <a href="{{ route('customer.register') }}">Daftar di sini</a></p>
        <p style="text-align:center;"><a href="{{ route('welcome') }}">← Kembali ke Beranda</a></p>
    </div>
</div>
@endsection
