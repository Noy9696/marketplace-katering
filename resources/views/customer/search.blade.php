@extends('layouts.app')

@section('title', 'Cari Katering')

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
<div class="page-title"><h1>Cari Katering</h1></div>

<div class="card">
    <form method="GET" action="{{ route('customer.search') }}" style="display:flex; gap:10px; flex-wrap:wrap;">
        <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Nama atau deskripsi katering..." style="flex:1; padding:8px; border:1px solid #ccc; border-radius:4px; min-width:200px;">
        <input type="text" name="location" value="{{ request('location') }}" placeholder="Lokasi / Kota..." style="width:200px; padding:8px; border:1px solid #ccc; border-radius:4px;">
        <button type="submit" class="btn btn-primary">Cari</button>
        <a href="{{ route('customer.search') }}" class="btn btn-secondary">Reset</a>
    </form>
</div>

@if($merchants->isEmpty())
    <div class="card" style="text-align:center; padding:40px;">
        <p style="color:#999;">Tidak ada katering yang ditemukan.</p>
    </div>
@else
    <p style="margin-bottom:15px; color:#666;">Ditemukan {{ $merchants->count() }} katering</p>
    <div class="grid-3">
        @foreach($merchants as $merchant)
        <div class="card" style="padding:20px;">
            <h3 style="margin-bottom:8px;">{{ $merchant->company_name }}</h3>
            <p style="color:#666; font-size:13px; margin-bottom:8px;">📍 {{ $merchant->address ?: 'Alamat tidak tersedia' }}</p>
            <p style="font-size:13px; margin-bottom:8px; color:#555;">{{ Str::limit($merchant->description, 100) }}</p>
            <p style="font-size:12px; color:#999; margin-bottom:12px;">📋 {{ $merchant->menus_count }} menu tersedia</p>
            <a href="{{ route('customer.merchant.show', $merchant) }}" class="btn btn-primary">Lihat Menu</a>
        </div>
        @endforeach
    </div>
@endif
@endsection
