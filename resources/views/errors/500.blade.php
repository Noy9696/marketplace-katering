@extends('layouts.app')

@section('title', 'Server Error')

@section('content')
<div style="text-align:center; padding:60px;">
    <h1 style="font-size:72px; color:#ccc;">500</h1>
    <h2>Terjadi Kesalahan</h2>
    <p style="color:#666; margin:15px 0;">Server sedang bermasalah. Coba lagi beberapa saat.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
</div>
@endsection