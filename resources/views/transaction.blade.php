@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/app.css') }}">

<div class="transaction-page">

<h2 class="transaction-title">
Transaksi Baru
</h2>

<div class="transaction-card">

<form method="POST" action="/transactions">

@csrf

<div class="form-group">
<label>Nama Customer</label>
<input 
type="text" 
name="customer_name" 
placeholder="Masukkan nama customer"
required>
</div>

<div class="form-group">
<label>Nomor Meja</label>
<input 
type="number" 
name="table_number" 
placeholder="Contoh: 5"
required>
</div>

<div class="form-group">
<label>Jumlah Orang</label>
<input 
type="number" 
name="people_count" 
placeholder="Contoh: 2"
required>
</div>

<button type="submit" class="transaction-btn">
Lanjut Pilih Produk
</button>

</form>

</div>

</div>

@endsection