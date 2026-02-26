@extends('layouts.app')

@section('title', 'Invoice ' . $order->invoice_number)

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
<div class="page-title" style="display:flex; justify-content:space-between; align-items:center;">
    <h1>Invoice Detail</h1>
    <div class="actions">
        <button onclick="window.print()" class="btn btn-secondary">🖨️ Print</button>
        <a href="{{ route('customer.orders.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>
</div>

<div class="card" style="max-width:700px;">
    <div style="border-bottom:2px solid #333; padding-bottom:15px; margin-bottom:20px;">
        <h2 style="font-size:22px;">INVOICE</h2>
        <p style="font-size:18px; font-weight:bold; color:#007bff;">{{ $order->invoice_number }}</p>
        <p style="color:#666;">Tanggal Order: {{ $order->created_at->format('d F Y H:i') }}</p>
    </div>

    <div class="grid-2" style="margin-bottom:20px;">
        <div>
            <h4 style="margin-bottom:8px;">Dari (Katering):</h4>
            <p><strong>{{ $order->merchant->company_name }}</strong></p>
            <p>{{ $order->merchant->address }}</p>
            <p>{{ $order->merchant->phone }}</p>
        </div>
        <div>
            <h4 style="margin-bottom:8px;">Kepada (Customer):</h4>
            <p><strong>{{ $order->customer->company_name }}</strong></p>
            <p>{{ $order->customer->address }}</p>
            <p>{{ $order->customer->phone }}</p>
        </div>
    </div>

    <table style="margin-bottom:20px;">
        <thead>
            <tr>
                <th>Menu</th>
                <th>Harga Satuan</th>
                <th>Jumlah</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $order->menu->name }}</td>
                <td>Rp {{ number_format($order->unit_price, 0, ',', '.') }}</td>
                <td>{{ $order->quantity }} porsi</td>
                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="text-align:right; font-weight:bold;">TOTAL:</td>
                <td style="font-weight:bold; font-size:16px;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div>
        <p><strong>Tanggal Pengiriman:</strong> {{ \Carbon\Carbon::parse($order->delivery_date)->format('d F Y') }}</p>
        <p><strong>Alamat Pengiriman:</strong> {{ $order->delivery_address }}</p>
        @if($order->notes)
        <p><strong>Catatan:</strong> {{ $order->notes }}</p>
        @endif
        <p style="margin-top:10px;"><strong>Status:</strong> <span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span></p>
    </div>
</div>
@endsection
