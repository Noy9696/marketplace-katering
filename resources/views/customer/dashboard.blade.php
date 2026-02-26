@extends('layouts.app')

@section('title', 'Dashboard Customer')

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
<div class="page-title">
    <h1>Dashboard - {{ $customer->company_name }}</h1>
    <p style="color:#666;">Selamat datang, {{ $customer->name }}</p>
</div>

<div class="grid-2" style="margin-bottom:30px;">
    <div class="stat-card">
        <p style="color:#666;">Total Pesanan</p>
        <h2>{{ $totalOrders }}</h2>
        <a href="{{ route('customer.orders.index') }}" class="btn btn-primary">Lihat Semua</a>
    </div>
    <div class="stat-card">
        <p style="color:#666;">Cari Katering</p>
        <h2>🔍</h2>
        <a href="{{ route('customer.search') }}" class="btn btn-primary">Cari Sekarang</a>
    </div>
</div>

<div class="card">
    <h3 style="margin-bottom:15px;">Pesanan Terbaru</h3>
    @if($recentOrders->isEmpty())
        <p style="color:#999;">Belum ada pesanan. <a href="{{ route('customer.search') }}">Cari katering sekarang!</a></p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Katering</th>
                    <th>Menu</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentOrders as $order)
                <tr>
                    <td>{{ $order->invoice_number }}</td>
                    <td>{{ $order->merchant->company_name }}</td>
                    <td>{{ $order->menu->name }}</td>
                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td><span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                    <td><a href="{{ route('customer.orders.show', $order) }}" class="btn btn-secondary">Detail</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
