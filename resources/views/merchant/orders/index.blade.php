@extends('layouts.app')

@section('title', 'Daftar Pesanan')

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
<div class="page-title"><h1>Daftar Pesanan Masuk</h1></div>
<div class="card">
    @if($orders->isEmpty())
        <p style="color:#999; text-align:center; padding:20px;">Belum ada pesanan masuk.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Menu</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Tgl Kirim</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>{{ $order->invoice_number }}</td>
                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                    <td>{{ $order->customer->company_name }}</td>
                    <td>{{ $order->menu->name }}</td>
                    <td>{{ $order->quantity }} porsi</td>
                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td>{{ \Carbon\Carbon::parse($order->delivery_date)->format('d/m/Y') }}</td>
                    <td><span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                    <td><a href="{{ route('merchant.orders.show', $order) }}" class="btn btn-secondary">Detail</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
