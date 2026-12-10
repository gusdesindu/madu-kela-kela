@extends('layouts.admin')
@section('title', 'Laporan Penjualan')
@section('page_title', 'Laporan Penjualan')
@section('content')
<div class="admin-kpis"><article class="kpi-card"><span>Pesanan</span><strong>72</strong><small>Data dummy</small></article><article class="kpi-card"><span>Madu Murni</span><strong>48</strong><small>Pesanan produk</small></article><article class="kpi-card"><span>Sarang Madu</span><strong>24</strong><small>Pesanan produk</small></article><article class="kpi-card"><span>Pelanggan Aktif</span><strong>48</strong><small>Data dummy</small></article></div>
<div class="admin-grid"><section class="admin-panel"><div class="panel-head"><h2>Ringkasan Aktivitas Bulanan</h2><button class="btn-admin-outline btn-admin" data-demo-action>Unduh</button></div><div class="chart-placeholder"><i class="chart-bar" style="height:45%"></i><i class="chart-bar" style="height:62%"></i><i class="chart-bar" style="height:54%"></i><i class="chart-bar" style="height:78%"></i><i class="chart-bar" style="height:68%"></i><i class="chart-bar" style="height:88%"></i></div><div class="chart-labels"><span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>Mei</span><span>Jun</span></div></section>
<aside class="admin-panel"><div class="panel-head"><h2>Ringkasan Produk</h2></div><div class="quick-list"><div class="quick-item"><span>Madu murni</span><strong>4 varian</strong></div><div class="quick-item"><span>Sarang madu</span><strong>2 varian</strong></div><div class="quick-item"><span>Lokasi</span><strong>Badung, Bali</strong></div></div></aside></div>
@endsection
