@extends('layouts.app')

@section('title', 'Madu Kela Kela — Madu Alami Badung, Bali')
@section('meta_description', 'Madu Kela Kela menyediakan madu murni dan sarang madu dari UMKM Badung, Bali.')

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="eyebrow">Madu alami Bali</span>
            <h1>Kemurnian Madu dari <em>Badung, Bali</em></h1>
            <p>Madu Kela Kela menghadirkan madu murni dan sarang madu dalam berbagai pilihan kemasan untuk kebutuhan sehari-hari.</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="{{ route('products') }}">Jelajahi Produk <span aria-hidden="true">→</span></a>
                <a class="btn btn-secondary" href="{{ route('about') }}">Kenali Kami</a>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?auto=format&fit=crop&w=900&q=85" alt="Madu alami dalam wadah kaca">
            </div>
            <div class="honey-drop">Alami<br>&amp; Segar</div>
        </div>
    </div>
</section>

<section class="section section-white">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">Pilihan produk</span>
            <h2>Produk Unggulan</h2>
            <p>Temukan pilihan madu murni dan sarang madu dengan kemasan yang sesuai untuk kebutuhan Anda.</p>
        </div>

        <div class="product-grid">
            <article class="product-card">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1587049352846-4a222e784d38?auto=format&fit=crop&w=700&q=85" alt="Madu murni pilihan pertama">
                    <span class="product-badge">Madu Murni</span>
                </div>
                <div class="product-body">
                    <h3>Madu Murni Klasik</h3>
                    <p>Madu alami dalam pilihan kemasan klasik untuk kebutuhan rumah tangga.</p>
                    <a class="product-link" href="{{ route('product.detail') }}">Lihat detail <span>→</span></a>
                </div>
            </article>

            <article class="product-card">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1471943311424-646960669fbc?auto=format&fit=crop&w=700&q=85" alt="Sarang madu alami">
                    <span class="product-badge">Sarang Madu</span>
                </div>
                <div class="product-body">
                    <h3>Sarang Madu Pilihan</h3>
                    <p>Produk sarang madu dalam varian ukuran yang dapat dipilih sesuai kebutuhan.</p>
                    <a class="product-link" href="{{ route('product.detail') }}">Lihat detail <span>→</span></a>
                </div>
            </article>

            <article class="product-card">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1587049352846-4a222e784d38?auto=format&fit=crop&w=700&q=85" alt="Kemasan madu murni">
                    <span class="product-badge">Kemasan</span>
                </div>
                <div class="product-body">
                    <h3>Madu Murni Ukuran Keluarga</h3>
                    <p>Pilihan kemasan madu untuk kebutuhan yang lebih banyak dan mudah disimpan.</p>
                    <a class="product-link" href="{{ route('product.detail') }}">Lihat detail <span>→</span></a>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="section">
    <div class="container intro-grid">
        <div class="intro-image">
            <img src="https://images.unsplash.com/photo-1587049352851-8d4e89133924?auto=format&fit=crop&w=900&q=85" alt="Proses pengemasan produk madu">
        </div>
        <div class="intro-copy">
            <span class="eyebrow">Tentang usaha</span>
            <h2>Madu Kela Kela</h2>
            <p>Madu Kela-Kela merupakan UMKM yang berlokasi di Badung, Bali, dan bergerak dalam penjualan madu alami serta produk sarang madu. Usaha ini berfokus pada pengemasan dan pemasaran produk dengan beragam pilihan ukuran.</p>
            <div class="feature-list">
                <div class="feature-item"><strong>Madu Murni</strong><span>Tersedia dalam 4 varian ukuran</span></div>
                <div class="feature-item"><strong>Sarang Madu</strong><span>Tersedia dalam 2 varian</span></div>
            </div>
            <a class="btn btn-primary" href="{{ route('about') }}">Selengkapnya</a>
        </div>
    </div>
</section>
@endsection
