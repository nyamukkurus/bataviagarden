@extends('layouts.app')
@section('title', 'Terima Kasih - BataviaGarden')
@section('content')
<section class="thankyou-page">
    <div class="thankyou-card fade-in">
        <span class="thankyou-icon">✓</span><h1>Terima Kasih!</h1>
        <p>Pesanan Anda telah diterima. Kami akan segera menghubungi Anda untuk konfirmasi lebih lanjut.</p>
        <div class="order-code"><span>Kode Pesanan</span><strong>{{ $kode }}</strong></div>
        <a href="{{ route('beranda') }}" class="btn">Kembali ke Beranda</a>
    </div>
</section>
@endsection
