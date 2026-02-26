@extends('layouts.app')

@section('title', $merchant->company_name)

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
<div style="margin-bottom:20px;">
    <a href="{{ route('customer.search') }}" style="color:#666;">← Kembali ke Pencarian</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <h1 style="font-size:24px; margin-bottom:8px;">{{ $merchant->company_name }}</h1>
    <p style="color:#666;">📍 {{ $merchant->address }}</p>
    <p style="color:#666;">📞 {{ $merchant->phone }}</p>
    @if($merchant->description)
        <p style="margin-top:10px;">{{ $merchant->description }}</p>
    @endif
</div>

<h2 style="margin-bottom:15px;">Menu Tersedia</h2>

@if($merchant->menus->isEmpty())
    <div class="card" style="text-align:center; padding:40px;">
        <p style="color:#999;">Katering ini belum memiliki menu.</p>
    </div>
@else
    <div class="grid-3">
        @foreach($merchant->menus as $menu)
        <div class="menu-card">
            @if($menu->photo)
                <img src="{{ asset('storage/' . $menu->photo) }}" alt="{{ $menu->name }}">
            @else
                <div class="no-photo">Tidak ada foto</div>
            @endif
            <div class="menu-card-body">
                <h3>{{ $menu->name }}</h3>
                @if($menu->category)
                    <p style="font-size:12px; color:#999;">📂 {{ $menu->category }}</p>
                @endif
                <p style="color:#666; font-size:13px; margin:8px 0;">{{ $menu->description }}</p>
                <p class="price">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                <a href="{{ route('customer.order.create', $menu) }}" class="btn btn-success" style="margin-top:10px; display:block; text-align:center;">Pesan Sekarang</a>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection
