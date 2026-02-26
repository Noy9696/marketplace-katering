@extends('layouts.app')

@section('title', 'Pesanan Saya')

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
<div class="page-title"><h1>Pesanan Saya</h1></div>
<div class="card">
    @if($orders->isEmpty())
        <p style="color:#999; text-align:center; padding:20px;">Belum ada pesanan. <a href="{{ route('customer.search') }}">Cari katering sekarang!</a></p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Katering</th>
                    <th>Menu</th>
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
                    <td>{{ $order->merchant->company_name }}</td>
                    <td>{{ $order->menu->name }}</td>
                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td>{{ \Carbon\Carbon::parse($order->delivery_date)->format('d/m/Y') }}</td>
                    <td><span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                    <td><a href="{{ route('customer.orders.show', $order) }}" class="btn btn-secondary">Invoice</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
