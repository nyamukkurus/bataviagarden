@extends('layouts.app')
@section('title', 'Produk - BataviaGarden')
@section('content')
<section class="page-shell">
    <div class="page-heading"><span class="eyebrow">Katalog tanaman</span><h1>Produk BataviaGarden</h1><p>Pilih tanaman hias yang cocok untuk ruang, acara, dan kebutuhan Anda.</p></div>
    <div class="search-wrap"><label for="search">Cari produk</label><input type="search" id="search" placeholder="Contoh: Monstera"></div>
    <div id="product-list" class="product-grid">
        @forelse($produk as $item)
            <article class="product-card" data-name="{{ strtolower($item->nama) }}">
                @if($item->gambar)
                    <img class="product-image" src="{{ asset('assets/img/'.ltrim($item->gambar, '/')) }}" alt="{{ $item->nama }}">
                @else
                    <div class="product-visual" aria-hidden="true">🌿</div>
                @endif
                <span class="product-category">Stok tersedia: {{ $item->stok }}</span>
                <h2>{{ $item->nama }}</h2>
                <p class="product-price">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                <form action="{{ route('keranjang.tambah') }}" method="POST">
                    @csrf
                    <input type="hidden" name="produk_id" value="{{ $item->id }}">
                    <button class="btn" type="submit" @disabled($item->stok <= 0)>{{ $item->stok <= 0 ? 'Stok Habis' : 'Tambah ke Keranjang' }}</button>
                </form>
            </article>
        @empty
            <p class="no-results">Produk aktif belum tersedia.</p>
        @endforelse
    </div>
</section>
@endsection
