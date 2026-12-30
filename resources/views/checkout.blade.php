@extends('layouts.app')
@section('title', 'Checkout - BataviaGarden')
@section('content')
<section class="page-shell">
    <div class="page-heading"><span class="eyebrow">Pemesanan</span><h1>Checkout</h1></div>
    @if($error)<div class="form-error">{{ $error }}</div>@endif
    <div class="checkout-layout">
        <section class="checkout-card">
            <h2>Ringkasan Pesanan</h2>
            <div class="table-wrap">
                <table class="summary-table">
                    <thead><tr><th>Produk</th><th>Jumlah</th><th>Harga</th><th>Total</th></tr></thead>
                    <tbody>
                    @foreach($keranjang as $item)
                        <tr><td data-label="Produk">{{ $item['nama'] }}</td><td data-label="Jumlah">{{ $item['jumlah'] }}</td><td data-label="Harga">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td><td data-label="Total">Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</td></tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="summary-total"><span>Total Harga</span><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
        </section>
        <section class="checkout-card">
            <h2>Data Penyewa</h2>
            <form action="{{ route('checkout.proses') }}" method="POST">
                @csrf
                <div class="input-group"><label for="name">Nama</label><input type="text" id="name" name="nama" value="{{ old('nama') }}" required></div>
                @error('nama')<p class="form-error">{{ $message }}</p>@enderror
                <div class="input-group"><label for="email">Email</label><input type="email" id="email" name="email" value="{{ old('email') }}" required></div>
                @error('email')<p class="form-error">{{ $message }}</p>@enderror
                <div class="input-group"><label for="phone">Telepon</label><input type="tel" id="phone" name="telepon" value="{{ old('telepon') }}" required></div>
                @error('telepon')<p class="form-error">{{ $message }}</p>@enderror
                <div class="input-group"><label for="address">Alamat</label><textarea id="address" name="alamat" required>{{ old('alamat') }}</textarea></div>
                @error('alamat')<p class="form-error">{{ $message }}</p>@enderror
                <button class="btn checkout-btn" type="submit" @disabled($error)>Kirim Pesanan</button>
            </form>
        </section>
    </div>
</section>
@endsection
