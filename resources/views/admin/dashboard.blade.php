@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="admin-kpis">
    <article class="kpi-card"><span>Total Produk</span><strong>6</strong><small>4 madu + 2 sarang</small></article>
    <article class="kpi-card"><span>Pesanan Baru</span><strong>12</strong><small>Perlu diproses</small></article>
    <article class="kpi-card"><span>Pelanggan</span><strong>48</strong><small>Data dummy</small></article>
    <article class="kpi-card"><span>Stok Perlu Cek</span><strong>3</strong><small>Varian terbatas</small></article>
</div>

<div class="admin-grid">
    <section class="admin-panel">
        <div class="panel-head"><h2>Pesanan Terbaru</h2><a class="btn-admin" href="{{ route('admin.orders') }}">Lihat semua</a></div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Produk</th><th>Status</th></tr></thead>
                <tbody>
                    <tr><td>#MK-1028</td><td>Pelanggan A</td><td>Madu Murni</td><td><span class="status status-pending">Baru</span></td></tr>
                    <tr><td>#MK-1027</td><td>Pelanggan B</td><td>Sarang Madu</td><td><span class="status status-process">Diproses</span></td></tr>
                    <tr><td>#MK-1026</td><td>Pelanggan C</td><td>Madu Murni</td><td><span class="status status-paid">Selesai</span></td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <aside class="admin-panel">
        <div class="panel-head"><h2>Akses Cepat</h2></div>
        <div class="quick-list">
            <a class="quick-item" href="{{ route('admin.products') }}"><span>Kelola katalog</span><strong>→</strong></a>
            <a class="quick-item" href="{{ route('admin.stock') }}"><span>Periksa stok</span><strong>→</strong></a>
            <a class="quick-item" href="{{ route('admin.reports') }}"><span>Lihat laporan</span><strong>→</strong></a>
        </div>
    </aside>
</div>
@endsection
