@extends('layouts.app')

@section('title', 'Profil Merchant')

@section('nav')
    <a href="{{ route('merchant.dashboard') }}">Dashboard</a>
    <a href="{{ route('merchant.menus.index') }}">Menu</a>
    <a href="{{ route('merchant.orders.index') }}">Pesanan</a>
    <a href="{{ route('merchant.profile') }}">Profil</a>
    <form method="POST" action="{{ route('merchant.logout') }}" style="display:inline;">
        @csrf
        <button type="submit" style="background:none; border:none; color:white; cursor:pointer;">Logout</button>
    </form>
@endsection

@section('content')
<div class="page-title"><h1>Profil Saya</h1></div>
<div class="card" style="max-width:600px;">
    <form method="POST" action="{{ route('merchant.profile.update') }}">
        @csrf
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ $merchant->name }}" required>
        </div>
        <div class="form-group">
            <label>Nama Perusahaan Katering</label>
            <input type="text" name="company_name" value="{{ $merchant->company_name }}" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ $merchant->email }}" required>
        </div>
        <div class="form-group">
            <label>Nomor Telepon</label>
            <input type="text" name="phone" value="{{ $merchant->phone }}">
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="address">{{ $merchant->address }}</textarea>
        </div>
        <div class="form-group">
            <label>Deskripsi Katering</label>
            <textarea name="description">{{ $merchant->description }}</textarea>
        </div>
        <hr style="margin:20px 0;">
        <p style="color:#666; margin-bottom:10px;">Kosongkan jika tidak ingin mengganti password</p>
        <div class="form-group">
            <label>Password Baru</label>
            <input type="password" name="password">
        </div>
        <div class="form-group">
            <label>Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation">
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection
