@extends('layouts.app')

@section('title', 'Produk — Madu Kela Kela')
@section('meta_description', 'Katalog madu murni dan sarang madu dari Madu Kela Kela.')

@section('content')
<section class="page-hero">
    <div class="container">
        <span class="breadcrumb">Beranda / Produk</span>
        <h1>Katalog Produk</h1>
        <p>Pilih madu murni atau sarang madu sesuai kebutuhan Anda.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">Madu murni</span>
            <h2>Empat Varian Ukuran</h2>
            <p>Ragam pilihan kemasan madu murni dari Madu Kela Kela.</p>
        </div>

        <div class="catalog-grid">
            @foreach ([
                ['Madu Murni Varian 1', 'Pilihan varian madu murni pertama dalam katalog usaha.'],
                ['Madu Murni Varian 2', 'Pilihan varian madu murni kedua dalam katalog usaha.'],
                ['Madu Murni Varian 3', 'Pilihan varian madu murni ketiga dalam katalog usaha.'],
                ['Madu Murni Varian 4', 'Pilihan varian madu murni keempat dalam katalog usaha.']
            ] as $index => $product)
            <article class="product-card">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1587049352846-4a222e784d38?auto=format&fit=crop&w=700&q=85" alt="{{ $product[0] }}">
                    <span class="product-badge">Varian {{ $index + 1 }}</span>
                </div>
                <div class="product-body">
                    <h3>{{ $product[0] }}</h3>
                    <p>{{ $product[1] }}</p>
                    <a class="product-link" href="{{ route('product.detail') }}">Lihat detail <span>→</span></a>
                </div>
            </article>
            @endforeach
        </div>

        <div class="section-heading" style="margin-top:72px">
            <span class="eyebrow">Sarang madu</span>
            <h2>Dua Pilihan Varian</h2>
            <p>Varian sarang madu yang tersedia untuk pelanggan.</p>
        </div>

        <div class="catalog-grid" style="grid-template-columns: repeat(2, 1fr)">
            @foreach ([
                ['Sarang Madu Varian 1', 'Pilihan sarang madu pertama dalam dua varian yang tersedia.'],
                ['Sarang Madu Varian 2', 'Pilihan sarang madu kedua dalam dua varian yang tersedia.']
            ] as $index => $product)
            <article class="product-card">
                <div class="product-image">
                    <img src="https://images.unsplash.com/photo-1471943311424-646960669fbc?auto=format&fit=crop&w=700&q=85" alt="{{ $product[0] }}">
                    <span class="product-badge">Varian {{ $index + 1 }}</span>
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
