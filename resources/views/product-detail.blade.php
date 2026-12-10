@extends('layouts.app')

@section('title', 'Detail Produk — Madu Kela Kela')
@section('meta_description', 'Detail produk madu murni Madu Kela Kela.')

@section('content')
<section class="page-hero">
    <div class="container">
        <span class="breadcrumb">Beranda / Produk / Detail</span>
        <h1>Detail Produk</h1>
    </div>
</section>

<section class="section">
    <div class="container detail-grid">
        <div class="detail-image">
            <img src="https://images.unsplash.com/photo-1587049352846-4a222e784d38?auto=format&fit=crop&w=900&q=85" alt="Madu murni Madu Kela Kela">
        </div>
        <div class="detail-copy">
            <span class="eyebrow">Madu murni</span>
            <h1>Madu Murni Pilihan</h1>
            <p>Madu murni dari Madu Kela Kela tersedia dalam empat pilihan varian ukuran. Varian ini menjadi bagian dari katalog produk yang berfokus pada penyediaan kemasan madu alami.</p>

            <div class="detail-meta">
                <div><span>Kategori</span><strong>Madu Murni</strong></div>
                <div><span>Lokasi UMKM</span><strong>Badung, Bali</strong></div>
                <div><span>Varian</span><strong>Pilihan ukuran 1–4</strong></div>
                <div><span>Fokus Produk</span><strong>Pengemasan &amp; Pemasaran</strong></div>
            </div>

            <div class="hero-actions">
                <a class="btn btn-primary" href="{{ route('contact') }}">Tanyakan Produk</a>
                <a class="btn btn-secondary" href="{{ route('products') }}">Kembali ke Katalog</a>
            </div>
        </div>
    </div>
</section>

<section class="section section-white">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">Produk lainnya</span>
            <h2>Jelajahi Pilihan Lain</h2>
        </div>
        <div class="product-grid">
            @foreach ([['Madu Murni Lainnya','Pilihan madu murni dalam varian ukuran lain.'],['Sarang Madu Varian 1','Pilihan sarang madu pertama.'],['Sarang Madu Varian 2','Pilihan sarang madu kedua.']] as $product)
            <article class="product-card">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1471943311424-646960669fbc?auto=format&fit=crop&w=700&q=85" alt="{{ $product[0] }}">
                </div>
                <div class="product-body">
                    <h3>{{ $product[0] }}</h3>
                    <p>{{ $product[1] }}</p>
                    <a class="product-link" href="{{ route('product.detail') }}">Lihat detail <span>→</span></a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
