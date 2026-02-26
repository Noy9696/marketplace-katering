@extends('layouts.app')

@section('title', 'Registrasi Merchant')

@section('content')
<div style="max-width:500px; margin:0 auto;">
    <div class="card">
        <h2 style="margin-bottom:20px;">Registrasi Katering / Merchant</h2>
        <form method="POST" action="{{ route('merchant.register.post') }}">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label>Nama Perusahaan Katering</label>
                <input type="text" name="company_name" value="{{ old('company_name') }}" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="phone" value="{{ old('phone') }}">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="address">{{ old('address') }}</textarea>
            </div>
            <div class="form-group">
                <label>Deskripsi Katering</label>
                <textarea name="description">{{ old('description') }}</textarea>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Daftar</button>
        </form>
        <p style="margin-top:15px; text-align:center;">Sudah punya akun? <a href="{{ route('merchant.login') }}">Login di sini</a></p>
    </div>
</div>
@endsection
