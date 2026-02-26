@extends('layouts.app')

@section('title', 'Detail Pesanan')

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
    <h1>Detail Pesanan</h1>
    <a href="{{ route('merchant.orders.index') }}" class="btn btn-secondary">← Kembali</a>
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

    <div style="margin-bottom:20px;">
        <p><strong>Tanggal Pengiriman:</strong> {{ \Carbon\Carbon::parse($order->delivery_date)->format('d F Y') }}</p>
        <p><strong>Alamat Pengiriman:</strong> {{ $order->delivery_address }}</p>
        @if($order->notes)
        <p><strong>Catatan:</strong> {{ $order->notes }}</p>
        @endif
        <p><strong>Status:</strong> <span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span></p>
    </div>

    <div>
        <h4 style="margin-bottom:10px;">Update Status Pesanan:</h4>
        <form method="POST" action="{{ route('merchant.orders.status', $order) }}" style="display:flex; gap:10px; align-items:center;">
            @csrf
            <select name="status" style="padding:8px; border:1px solid #ccc; border-radius:4px;">
                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <button type="submit" class="btn btn-primary">Update Status</button>
        </form>
    </div>
</div>
@endsection
