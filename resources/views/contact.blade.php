@extends('layouts.app')

@section('title', 'Kontak — Madu Kela Kela')
@section('meta_description', 'Informasi lokasi dan kontak Madu Kela Kela di Badung, Bali.')

@section('content')
<section class="page-hero">
    <div class="container">
        <span class="breadcrumb">Beranda / Kontak</span>
        <h1>Hubungi Madu Kela Kela</h1>
        <p>Informasi dasar usaha dan lokasi Madu Kela Kela.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <aside class="contact-card">
            <h2>Informasi Usaha</h2>
            <p>Untuk pertanyaan mengenai katalog madu murni dan sarang madu.</p>

            <div class="contact-item">
                <span>Nama Usaha</span>
                <strong>Madu Kela Kela</strong>
            </div>
            <div class="contact-item">
                <span>Lokasi</span>
                <strong>Badung, Bali</strong>
            </div>
            <div class="contact-item">
                <span>Bidang Usaha</span>
                <strong>Madu Murni &amp; Sarang Madu</strong>
            </div>
        </aside>

        <form class="contact-form" id="contactForm">
            <div class="section-heading" style="text-align:left;margin:0 0 24px">
                <span class="eyebrow">Pesan</span>
                <h2 style="font-size:34px;margin:10px 0 6px">Tulis Pesan Anda</h2>
                <p>Formulir ini merupakan tampilan frontend dan belum mengirim data.</p>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Nama</label>
                    <input id="name" name="name" type="text" placeholder="Nama Anda">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" placeholder="nama@email.com">
                </div>
                <div class="form-group full">
                    <label for="subject">Topik</label>
                    <input id="subject" name="subject" type="text" placeholder="Pertanyaan mengenai produk">
                </div>
                <div class="form-group full">
                    <label for="message">Pesan</label>
                    <textarea id="message" name="message" placeholder="Tuliskan pesan Anda"></textarea>
                </div>
            </div>
            <button class="btn btn-primary" type="submit" style="margin-top:18px">Kirim Pesan</button>
        </form>
    </div>
</section>
@endsection
