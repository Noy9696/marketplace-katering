@extends('layouts.app')

@section('title', 'Buat Pesanan')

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
<div class="page-title"><h1>Buat Pesanan</h1></div>

<div class="grid-2">
    <div>
        <div class="card">
            <h3 style="margin-bottom:10px;">Detail Menu</h3>
            @if($menu->photo)
                <img src="{{ asset('storage/' . $menu->photo) }}" style="width:100%; border-radius:4px; margin-bottom:10px;">
            @endif
            <h2>{{ $menu->name }}</h2>
            <p style="color:#666; margin:8px 0;">{{ $menu->description }}</p>
            <p style="color:#999; font-size:13px;">Oleh: {{ $menu->merchant->company_name }}</p>
            <p class="price" style="margin-top:10px; font-size:22px;">Rp {{ number_format($menu->price, 0, ',', '.') }} / porsi</p>
        </div>
    </div>

    <div>
        <div class="card">
            <h3 style="margin-bottom:15px;">Form Pesanan</h3>
            <form method="POST" action="{{ route('customer.order.store') }}">
                @csrf
                <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                <div class="form-group">
                    <label>Jumlah Porsi</label>
                    <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1" required>
                </div>
                <div class="form-group">
                    <label>Tanggal Pengiriman</label>
                    <input type="date" name="delivery_date" value="{{ old('delivery_date') }}" min="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label>Alamat Pengiriman</label>
                    <textarea name="delivery_address" required>{{ old('delivery_address', session('customer_address')) }}</textarea>
                </div>
                <div class="form-group">
                    <label>Catatan (opsional)</label>
                    <textarea name="notes">{{ old('notes') }}</textarea>
                </div>
                <div class="card" style="background:#f9f9f9; margin-bottom:15px;">
                    <p>Harga satuan: Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                    <p id="total-display" style="font-weight:bold; font-size:16px; margin-top:5px;">Total: Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                </div>
                <button type="submit" class="btn btn-success" style="width:100%; padding:12px; font-size:16px;">Konfirmasi Pesanan</button>
            </form>
        </div>
    </div>
</div>

<script>
    const price = {{ $menu->price }};
    document.getElementById('quantity').addEventListener('input', function() {
        const qty = parseInt(this.value) || 0;
        const total = price * qty;
        document.getElementById('total-display').textContent = 'Total: Rp ' + total.toLocaleString('id-ID');
    });
</script>
@endsection
