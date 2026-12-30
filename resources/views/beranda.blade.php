@extends('layouts.app')
@section('title', 'BataviaGarden - Sewa Tanaman Hias')
@section('content')
<section class="hero fade-in" id="beranda">
    <div class="hero-copy">
        <span class="eyebrow">Hijaukan setiap ruang</span>
        <h1>Tanaman hias untuk suasana yang lebih hidup</h1>
        <p>BataviaGarden menghadirkan layanan rental tanaman hias, dekorasi, dan penataan hijau untuk rumah, kantor, acara, dan ruang komersial.</p>
        <div class="hero-actions"><a class="btn" href="{{ route('produk.index') }}">Lihat Produk</a><a class="btn btn-secondary" href="#kontak">Hubungi Kami</a></div>
    </div>
    <div class="hero-visual" aria-hidden="true"><span>🌿</span></div>
</section>
<section class="section fade-in" id="tentang">
    <div class="section-heading"><span class="eyebrow">Tentang Kami</span><h2>Sentuhan alam untuk ruang yang lebih nyaman</h2></div>
    <div class="about-grid">
        <p>BataviaGarden adalah layanan sewa tanaman hias untuk kebutuhan indoor dan outdoor. Kami memilih tanaman sehat dan cocok untuk berbagai konsep interior maupun acara.</p>
        <p>Tim kami membantu konsultasi, pemilihan tanaman, pengiriman, pemasangan, perawatan, dan pengambilan kembali sehingga proses rental terasa mudah.</p>
    </div>
</section>
<section class="section section-tint fade-in" id="layanan">
    <div class="section-heading"><span class="eyebrow">Layanan</span><h2>Rental dan dekorasi tanaman untuk setiap kebutuhan</h2></div>
    <div class="feature-grid">
        <article class="feature-card"><span>🏠</span><h3>Rental Rumah & Kantor</h3><p>Tanaman indoor untuk ruang kerja, lobby, hunian, dan area komersial.</p></article>
        <article class="feature-card"><span>🎉</span><h3>Dekorasi Acara</h3><p>Penataan tanaman untuk pesta, konferensi, pameran, dan event brand.</p></article>
        <article class="feature-card"><span>🌱</span><h3>Perawatan & Pengiriman</h3><p>Dukungan pengiriman, pemasangan, perawatan, serta pengambilan kembali.</p></article>
    </div>
</section>
<section class="section fade-in" id="galeri">
    <div class="section-heading"><span class="eyebrow">Galeri</span><h2>Inspirasi penataan tanaman</h2></div>
    <div class="gallery-grid">
        <div class="gallery-card gallery-one"><span>Indoor Corner</span></div>
        <div class="gallery-card gallery-two"><span>Office Greenery</span></div>
        <div class="gallery-card gallery-three"><span>Event Decoration</span></div>
        <div class="gallery-card gallery-four"><span>Outdoor Lounge</span></div>
    </div>
</section>
<section class="section section-tint fade-in" id="testimoni">
    <div class="section-heading"><span class="eyebrow">Testimoni</span><h2>Dipercaya untuk menghadirkan suasana hijau</h2></div>
    <div class="testimonial-grid">
        <blockquote><p>"Tanaman datang sehat dan penataannya membuat kantor kami terasa lebih segar."</p><cite>Rina - Manager Kantor</cite></blockquote>
        <blockquote><p>"Pelayanan cepat, pilihan tanaman lengkap, dan proses pengambilan sangat mudah."</p><cite>Dimas - Event Organizer</cite></blockquote>
        <blockquote><p>"BataviaGarden membantu rumah kami terlihat lebih hidup tanpa repot merawat sendiri."</p><cite>Sari - Pemilik Rumah</cite></blockquote>
    </div>
</section>
<section class="section contact-section fade-in" id="kontak">
    <div>
        <span class="eyebrow">Kontak</span><h2>Siap menghijaukan ruang Anda?</h2>
        <p>Konsultasikan kebutuhan tanaman, lokasi, dan jadwal acara Anda bersama tim BataviaGarden.</p>
        <div class="contact-details">
            <p><strong>WhatsApp:</strong> <a href="https://wa.me/6281234567890">+62 812-3456-7890</a></p>
            <p><strong>Email:</strong> <a href="mailto:hello@bataviagarden.id">hello@bataviagarden.id</a></p>
            <p><strong>Jam layanan:</strong> Senin - Sabtu, 09.00 - 17.00</p>
        </div>
    </div>
    <div class="contact-card">
        <h3>Kirim Pesan</h3>
        <form action="{{ route('kontak.store') }}" method="POST">
            @csrf
            <div class="input-group"><label for="contact-name">Nama</label><input type="text" id="contact-name" name="nama" value="{{ old('nama') }}" required></div>
            @error('nama')<p class="form-error">{{ $message }}</p>@enderror
            <div class="input-group"><label for="contact-email">Email</label><input type="email" id="contact-email" name="email" value="{{ old('email') }}" required></div>
            @error('email')<p class="form-error">{{ $message }}</p>@enderror
            <div class="input-group"><label for="contact-message">Pesan</label><textarea id="contact-message" name="pesan" required>{{ old('pesan') }}</textarea></div>
            @error('pesan')<p class="form-error">{{ $message }}</p>@enderror
            <button class="btn" type="submit">Kirim Pesan</button>
        </form>
    </div>
</section>
@endsection
