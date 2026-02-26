@extends('layouts.app')

@section('title', 'Profil Customer')

@section('nav')
    <a href="{{ route('customer.dashboard') }}">Dashboard</a>
    <a href="{{ route('customer.search') }}">Cari Katering</a>
    <a href="{{ route('customer.orders.index') }}">Pesanan Saya</a>
    <a href="{{ route('customer.profile') }}">Profil</a>
    <form method="POST" action="{{ route('customer.logout') }}" style="display:inline;">
        @csrf
        <button type="submit" style="background:none; border:none; color:white; cursor:pointer;">Logout</button>
    </form>
@endsection

@section('content')
<div class="page-title"><h1>Profil Saya</h1></div>
<div class="card" style="max-width:600px;">
    <form method="POST" action="{{ route('customer.profile.update') }}">
        @csrf
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ $customer->name }}" required>
        </div>
        <div class="form-group">
            <label>Nama Perusahaan / Kantor</label>
            <input type="text" name="company_name" value="{{ $customer->company_name }}" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ $customer->email }}" required>
        </div>
        <div class="form-group">
            <label>Nomor Telepon</label>
            <input type="text" name="phone" value="{{ $customer->phone }}">
        </div>
        <div class="form-group">
            <label>Alamat Kantor</label>
            <textarea name="address">{{ $customer->address }}</textarea>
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
