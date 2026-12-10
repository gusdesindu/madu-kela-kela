@extends('layouts.admin')
@section('title', 'Kelola Pesanan')
@section('page_title', 'Kelola Pesanan')
@section('content')
<div class="page-toolbar"><div class="filter-row"><button class="active">Semua</button><button>Baru</button><button>Diproses</button><button>Selesai</button></div><input class="search-input" type="search" placeholder="Cari pesanan..."></div>
<section class="admin-panel"><div class="table-wrap"><table class="admin-table"><thead><tr><th>ID Pesanan</th><th>Pelanggan</th><th>Produk</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<tr><td>#MK-1028</td><td>Pelanggan A</td><td>Madu Murni</td><td><span class="status status-pending">Baru</span></td><td class="actions"><a class="action-btn" href="#" data-demo-action>Detail</a><a class="action-btn" href="#" data-demo-action>Ubah</a></td></tr>
<tr><td>#MK-1027</td><td>Pelanggan B</td><td>Sarang Madu</td><td><span class="status status-process">Diproses</span></td><td class="actions"><a class="action-btn" href="#" data-demo-action>Detail</a><a class="action-btn" href="#" data-demo-action>Ubah</a></td></tr>
<tr><td>#MK-1026</td><td>Pelanggan C</td><td>Madu Murni</td><td><span class="status status-paid">Selesai</span></td><td class="actions"><a class="action-btn" href="#" data-demo-action>Detail</a></td></tr>
</tbody></table></div></section>
@endsection
