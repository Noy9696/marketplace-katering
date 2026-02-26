@extends('layouts.app')

@section('title', 'Akses Ditolak')

@section('content')
<div style="text-align:center; padding:60px;">
    <h1 style="font-size:72px; color:#ccc;">403</h1>
    <h2>Akses Ditolak</h2>
    <p style="color:#666; margin:15px 0;">Kamu tidak punya izin untuk mengakses halaman ini.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
</div>
@endsection