<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="brand brand-light" href="{{ route('home') }}">
                <span class="brand-icon" aria-hidden="true">
                    <svg viewBox="0 0 48 48"><path d="M24 5 39 13v18L24 39 9 31V13l15-8Z" fill="currentColor"/><path d="m24 11 9 5-9 5-9-5 9-5Zm-10 9 9 5v9l-9-5v-9Zm20 0v9l-9 5v-9l9-5Z" fill="#754421"/></svg>
                </span>
                <span class="brand-copy"><strong>Madu Kela Kela</strong><small>Madu Alami & Sarang Madu</small></span>
            </a>
            <p>UMKM madu alami dan sarang madu yang berlokasi di Badung, Bali.</p>
        </div>

        <div>
            <h3>Jelajahi</h3>
            <a href="{{ route('about') }}">Profil UMKM</a>
            <a href="{{ route('products') }}">Katalog Produk</a>
            <a href="{{ route('contact') }}">Hubungi Kami</a>
        </div>

        <div>
            <h3>Lokasi</h3>
            <p>Badung, Bali</p>
            <p class="footer-note">Informasi layanan dan pemesanan dapat ditanyakan melalui halaman kontak.</p>
        </div>
    </div>
    <div class="container footer-bottom">
        <p>&copy; {{ date('Y') }} Madu Kela Kela.</p>
        <a href="{{ route('admin.login') }}">Masuk Admin</a>
    </div>
</footer>
