@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan')

@section('content')
<div style="text-align:center; padding:60px;">
    <h1 style="font-size:72px; color:#ccc;">404</h1>
    <h2>Halaman Tidak Ditemukan</h2>
    <p style="color:#666; margin:15px 0;">Halaman yang kamu cari tidak ada.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
</div>
@endsection