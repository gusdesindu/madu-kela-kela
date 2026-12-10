@extends('layouts.admin')
@section('title', 'Kelola Produk')
@section('page_title', 'Kelola Produk')
@section('content')
<div class="page-toolbar"><div class="filter-row"><button class="active">Semua</button><button>Madu Murni</button><button>Sarang Madu</button></div><div><input class="search-input" type="search" placeholder="Cari produk..."><button class="btn-admin" data-demo-action>+ Tambah Produk</button></div></div>
<section class="admin-panel"><div class="table-wrap"><table class="admin-table"><thead><tr><th>Produk</th><th>Kategori</th><th>Varian</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<tr><td>Madu Murni Pilihan</td><td>Madu Murni</td><td>4 varian</td><td><span class="status status-active">Aktif</span></td><td class="actions"><a class="action-btn" href="#" data-demo-action>Detail</a><a class="action-btn" href="#" data-demo-action>Edit</a><a class="action-btn danger" href="#" data-demo-action>Hapus</a></td></tr>
<tr><td>Sarang Madu Pilihan</td><td>Sarang Madu</td><td>2 varian</td><td><span class="status status-active">Aktif</span></td><td class="actions"><a class="action-btn" href="#" data-demo-action>Detail</a><a class="action-btn" href="#" data-demo-action>Edit</a><a class="action-btn danger" href="#" data-demo-action>Hapus</a></td></tr>
</tbody></table></div></section>
@endsection
