@extends('layouts.app')

@section('title', 'Tambah Menu')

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
<div class="page-title"><h1>Tambah Menu Baru</h1></div>
<div class="card" style="max-width:600px;">
    <form method="POST" action="{{ route('merchant.menus.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Nama Menu</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>
        <div class="form-group">
            <label>Kategori (opsional)</label>
            <input type="text" name="category" value="{{ old('category') }}" placeholder="cth: Nasi Box, Prasmanan">
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="description" required>{{ old('description') }}</textarea>
        </div>
        <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="price" value="{{ old('price') }}" min="0" step="500" required>
        </div>
        <div class="form-group">
            <label>Foto Menu</label>
            <input type="file" name="photo" accept="image/*">
        </div>
        <div class="actions">
            <button type="submit" class="btn btn-primary">Simpan Menu</button>
            <a href="{{ route('merchant.menus.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
