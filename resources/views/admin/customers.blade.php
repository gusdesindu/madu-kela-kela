@extends('layouts.admin')
@section('title', 'Kelola Pelanggan')
@section('page_title', 'Kelola Pelanggan')
@section('content')
<div class="page-toolbar"><div><strong>48 pelanggan dummy</strong></div><input class="search-input" type="search" placeholder="Cari pelanggan..."></div>
<section class="admin-panel"><div class="table-wrap"><table class="admin-table"><thead><tr><th>Nama</th><th>Email</th><th>Lokasi</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<tr><td>Pelanggan A</td><td>pelanggan.a@example.com</td><td>Badung</td><td><span class="status status-active">Aktif</span></td><td class="actions"><a class="action-btn" href="#" data-demo-action>Detail</a><a class="action-btn" href="#" data-demo-action>Edit</a></td></tr>
<tr><td>Pelanggan B</td><td>pelanggan.b@example.com</td><td>Bali</td><td><span class="status status-active">Aktif</span></td><td class="actions"><a class="action-btn" href="#" data-demo-action>Detail</a><a class="action-btn" href="#" data-demo-action>Edit</a></td></tr>
<tr><td>Pelanggan C</td><td>pelanggan.c@example.com</td><td>Bali</td><td><span class="status status-inactive">Tidak Aktif</span></td><td class="actions"><a class="action-btn" href="#" data-demo-action>Detail</a><a class="action-btn" href="#" data-demo-action>Edit</a></td></tr>
</tbody></table></div></section>
@endsection
