@extends('layouts.app')

@section('title', 'Daftar Menu')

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
<div class="page-title" style="display:flex; justify-content:space-between; align-items:center;">
    <h1>Daftar Menu</h1>
    <a href="{{ route('merchant.menus.create') }}" class="btn btn-primary">+ Tambah Menu</a>
</div>

@if($menus->isEmpty())
    <div class="card" style="text-align:center; padding:40px;">
        <p style="color:#999; margin-bottom:15px;">Belum ada menu. Tambahkan menu pertama Anda!</p>
        <a href="{{ route('merchant.menus.create') }}" class="btn btn-primary">Tambah Menu</a>
    </div>
@else
    <div class="grid-3">
        @foreach($menus as $menu)
        <div class="menu-card">
            @if($menu->photo)
                <img src="{{ asset('storage/' . $menu->photo) }}" alt="{{ $menu->name }}">
            @else
                <div class="no-photo">Tidak ada foto</div>
            @endif
            <div class="menu-card-body">
                <h3>{{ $menu->name }}</h3>
                <p style="color:#666; font-size:13px; margin:8px 0;">{{ Str::limit($menu->description, 80) }}</p>
                @if($menu->category)
                    <p style="font-size:12px; color:#999; margin-bottom:8px;">📂 {{ $menu->category }}</p>
                @endif
                <p class="price">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                <div class="actions" style="margin-top:12px;">
                    <a href="{{ route('merchant.menus.edit', $menu) }}" class="btn btn-secondary">Edit</a>
                    <form method="POST" action="{{ route('merchant.menus.destroy', $menu) }}" onsubmit="return confirm('Hapus menu ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection
