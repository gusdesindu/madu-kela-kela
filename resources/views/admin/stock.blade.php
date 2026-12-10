@extends('layouts.admin')
@section('title', 'Kelola Stok')
@section('page_title', 'Kelola Stok')
@section('content')
<div class="page-toolbar"><div><strong>Ringkasan stok dummy</strong></div><button class="btn-admin" data-demo-action>+ Perbarui Stok</button></div>
<section class="admin-panel"><div class="table-wrap"><table class="admin-table"><thead><tr><th>Produk</th><th>Varian</th><th>Stok</th><th>Level</th><th>Aksi</th></tr></thead><tbody>
<tr><td>Madu Murni</td><td>Varian 1</td><td>24</td><td><div class="stock-bar"><i style="width:80%"></i></div></td><td><a class="action-btn" href="#" data-demo-action>Perbarui</a></td></tr>
<tr><td>Madu Murni</td><td>Varian 2</td><td>18</td><td><div class="stock-bar"><i style="width:60%"></i></div></td><td><a class="action-btn" href="#" data-demo-action>Perbarui</a></td></tr>
<tr><td>Sarang Madu</td><td>Varian 1</td><td>5</td><td><div class="stock-bar"><i style="width:20%;background:#E6A23C"></i></div></td><td><a class="action-btn" href="#" data-demo-action>Perbarui</a></td></tr>
</tbody></table></div></section>
@endsection
