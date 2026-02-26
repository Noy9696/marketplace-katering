@extends('layouts.app')

@section('title', 'Dashboard Merchant')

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
<div class="page-title">
    <h1>Dashboard - {{ $merchant->company_name }}</h1>
    <p style="color:#666;">Selamat datang, {{ $merchant->name }}</p>
</div>

<div class="grid-3" style="margin-bottom:30px;">
    <div class="stat-card">
        <p style="color:#666;">Total Menu</p>
        <h2>{{ $totalMenus }}</h2>
        <a href="{{ route('merchant.menus.index') }}" class="btn btn-primary">Kelola Menu</a>
    </div>
    <div class="stat-card">
        <p style="color:#666;">Total Pesanan</p>
        <h2>{{ $totalOrders }}</h2>
        <a href="{{ route('merchant.orders.index') }}" class="btn btn-primary">Lihat Semua</a>
    </div>
    <div class="stat-card">
        <p style="color:#666;">Pesanan Pending</p>
        <h2 style="color:#856404;">{{ $pendingOrders }}</h2>
        <a href="{{ route('merchant.orders.index') }}" class="btn btn-secondary">Proses</a>
    </div>
</div>

<div class="card">
    <h3 style="margin-bottom:15px;">Pesanan Terbaru</h3>
    @if($recentOrders->isEmpty())
        <p style="color:#999;">Belum ada pesanan masuk.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Customer</th>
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
                    <td>{{ $order->customer->company_name }}</td>
                    <td>{{ $order->menu->name }}</td>
                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td><span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                    <td><a href="{{ route('merchant.orders.show', $order) }}" class="btn btn-secondary">Detail</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
