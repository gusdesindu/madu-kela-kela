@extends('layouts.app')

@section('title', 'Profil UMKM — Madu Kela Kela')
@section('meta_description', 'Profil Madu Kela Kela, UMKM madu alami dan sarang madu di Badung, Bali.')

@section('content')
<section class="page-hero">
    <div class="container">
        <span class="breadcrumb">Beranda / Profil UMKM</span>
        <h1>Profil Madu Kela Kela</h1>
        <p>UMKM asal Badung, Bali yang berfokus pada penjualan madu murni dan sarang madu.</p>
    </div>
</section>

<section class="section">
    <div class="container profile-grid">
        <div class="profile-image">
            <img src="https://images.unsplash.com/photo-1587049352851-8d4e89133924?auto=format&fit=crop&w=900&q=85" alt="Sarang madu dan madu alami">
        </div>
        <div class="profile-copy">
            <span class="eyebrow">Tentang kami</span>
            <h2>Madu alami dengan pengemasan yang diperhatikan</h2>
            <p>Madu Kela-Kela merupakan UMKM yang berlokasi di Badung, Bali, dan bergerak dalam penjualan madu alami serta produk sarang madu.</p>
            <p>Usaha ini menyediakan berbagai pilihan ukuran madu dengan fokus pada pengemasan dan pemasaran produk. Setiap produk ditampilkan secara jelas agar pelanggan dapat mengenali pilihan madu murni dan sarang madu yang tersedia.</p>
        </div>
    </div>
</section>

<section class="section section-white">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">Fokus usaha</span>
            <h2>Kegiatan Utama Madu Kela Kela</h2>
        </div>
        <div class="info-cards">
            <article class="info-card">
                <span class="number">01</span>
                <h3>Penjualan Madu Murni</h3>
                <p>Menyediakan madu murni dalam empat varian ukuran yang dipasarkan sebagai pilihan pelanggan.</p>
            </article>
            <article class="info-card">
                <span class="number">02</span>
                <h3>Penjualan Sarang Madu</h3>
                <p>Menyediakan sarang madu dalam dua varian untuk memenuhi beragam kebutuhan pembelian.</p>
            </article>
            <article class="info-card">
                <span class="number">03</span>
                <h3>Pengemasan &amp; Pemasaran</h3>
                <p>Fokus pada pengemasan dan penyajian produk agar mudah dikenali serta dipasarkan kepada pelanggan.</p>
            </article>
        </div>
    </div>
</section>

<section class="section">
    <div class="container profile-grid">
        <div class="profile-copy">
            <span class="eyebrow">Lokasi usaha</span>
            <h2>Badung, Bali</h2>
            <p>Madu Kela Kela berlokasi di kawasan Badung, Bali. Informasi rinci lokasi dan layanan dapat dilengkapi pada tahap pengembangan berikutnya.</p>
            <a class="btn btn-primary" href="{{ route('contact') }}">Lihat halaman kontak</a>
        </div>
        <div class="profile-image">
            <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=900&q=85" alt="Pemandangan Bali">
        </div>
    </div>
</section>
@endsection
