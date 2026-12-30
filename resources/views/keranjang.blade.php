@extends('layouts.app')
@section('title', 'Keranjang - BataviaGarden')
@section('content')
<section class="page-shell">
    <div class="page-heading"><span class="eyebrow">Belanja</span><h1>Keranjang Anda</h1></div>
    @if(empty($keranjang))
        <div class="empty-state"><span>🛒</span><h2>Keranjang masih kosong</h2><p>Tambahkan tanaman pilihan Anda untuk melanjutkan pemesanan.</p><a class="btn" href="{{ route('produk.index') }}">Lihat Produk</a></div>
    @else
        <div class="cart-layout">
            <div class="table-wrap">
                <table class="cart-table">
                    <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @foreach($keranjang as $item)
                        <tr>
                            <td data-label="Produk"><strong>{{ $item['nama'] }}</strong></td>
                            <td data-label="Harga">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                            <td data-label="Jumlah">
                                <form class="quantity-control" action="{{ route('keranjang.update', $item['produk_id']) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="quantity-btn" type="submit" name="jumlah" value="{{ max(1, $item['jumlah'] - 1) }}" @disabled($item['jumlah'] <= 1)>−</button>
                                    <span>{{ $item['jumlah'] }}</span>
                                    <button class="quantity-btn" type="submit" name="jumlah" value="{{ $item['jumlah'] + 1 }}" @disabled(!$item['tersedia'] || $item['jumlah'] >= $item['stok'])>+</button>
                                </form>
                            </td>
                            <td data-label="Subtotal">Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</td>
                            <td data-label="Aksi"><form action="{{ route('keranjang.hapus', $item['produk_id']) }}" method="POST">@csrf @method('DELETE')<button class="remove-btn" type="submit">Hapus</button></form></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <aside class="cart-summary"><h2>Ringkasan Belanja</h2><div><span>Total</span><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></div><a class="btn" href="{{ route('checkout.index') }}">Lanjut ke Checkout</a></aside>
        </div>
    @endif
</section>
@endsection
