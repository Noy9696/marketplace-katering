@extends('layouts.app')

@section('title', 'Marketplace Katering - Beranda')

@section('content')
<div style="text-align:center; padding: 60px 20px;">
    <h1 style="font-size:36px; margin-bottom:15px;">🍱 Marketplace Katering</h1>
    <p style="font-size:18px; color:#666; margin-bottom:40px;">Platform yang menghubungkan katering terbaik dengan kantor Anda</p>

    <div class="grid-2" style="max-width:600px; margin:0 auto;">
        <div class="card" style="text-align:center;">
            <h2 style="margin-bottom:10px;">🏪 Untuk Katering</h2>
            <p style="color:#666; margin-bottom:20px;">Daftarkan usaha katering Anda dan terima pesanan dari kantor-kantor.</p>
            <a href="{{ route('merchant.register') }}" class="btn btn-primary" style="margin-right:8px;">Daftar</a>
            <a href="{{ route('merchant.login') }}" class="btn btn-secondary">Login</a>
        </div>
        <div class="card" style="text-align:center;">
            <h2 style="margin-bottom:10px;">🏢 Untuk Kantor</h2>
            <p style="color:#666; margin-bottom:20px;">Temukan katering terbaik untuk kebutuhan makan siang karyawan Anda.</p>
            <a href="{{ route('customer.register') }}" class="btn btn-primary" style="margin-right:8px;">Daftar</a>
            <a href="{{ route('customer.login') }}" class="btn btn-secondary">Login</a>
        </div>
    </div>
</div>
@endsection
