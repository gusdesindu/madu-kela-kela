<header class="site-header" id="siteHeader">
    <div class="container navbar">
        <a class="brand" href="{{ route('home') }}" aria-label="Beranda Madu Kela Kela">
            <span class="brand-icon" aria-hidden="true">
                <svg viewBox="0 0 48 48" role="img"><path d="M24 5 39 13v18L24 39 9 31V13l15-8Z" fill="currentColor"/><path d="m24 11 9 5-9 5-9-5 9-5Zm-10 9 9 5v9l-9-5v-9Zm20 0v9l-9 5v-9l9-5Z" fill="#FFF3D6"/></svg>
            </span>
            <span class="brand-copy"><strong>Madu Kela Kela</strong><small>Badung, Bali</small></span>
        </a>

        <button class="nav-toggle" id="navToggle" type="button" aria-expanded="false" aria-controls="primaryNav" aria-label="Buka menu">
            <span></span><span></span><span></span>
        </button>

        <nav class="nav-links" id="primaryNav" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Profil UMKM</a>
            <a href="{{ route('products') }}" class="{{ request()->routeIs('products') || request()->routeIs('product.detail') ? 'active' : '' }}">Produk</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a>
        </nav>

        <a class="nav-action" href="{{ route('products') }}">Lihat Produk</a>
    </div>
</header>
