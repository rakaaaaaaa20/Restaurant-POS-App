@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/addproduct.css') }}">

<div class="add-product-page">

<h2 class="page-title">Tambah Produk</h2>

<div class="product-card">

<form action="/products/store" method="POST" enctype="multipart/form-data">
@csrf

<!-- ERROR GLOBAL -->
@if ($errors->any())
<div style="color:red; margin-bottom:15px;">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="form-group">
<label>Nama Produk</label>
<input type="text" name="name" value="{{ old('name') }}" required>
@error('name')
<small style="color:red">{{ $message }}</small>
@enderror
</div>

<div class="form-group">
<label>Harga</label>
<input type="number" name="price" value="{{ old('price') }}" required>
@error('price')
<small style="color:red">{{ $message }}</small>
@enderror
</div>

<div class="form-group">
<label>Stock</label>
<input type="number" name="stock" value="{{ old('stock') }}" required>
@error('stock')
<small style="color:red">{{ $message }}</small>
@enderror
</div>

<div class="form-group">
<label>Kategori</label>
<select name="category" required>
    <option value="">-- Pilih Kategori --</option>
    <option value="drink" {{ old('category')=='drink'?'selected':'' }}>Drink</option>
    <option value="food" {{ old('category')=='food'?'selected':'' }}>Food</option>
</select>
@error('category')
<small style="color:red">{{ $message }}</small>
@enderror
</div>

<div class="form-group">
<label>Gambar Produk</label>
<input type="file" name="image" accept="image/*" required>
@error('image')
<small style="color:red">{{ $message }}</small>
@enderror
</div>

<button class="submit-btn">
Simpan Produk
</button>

</form>

</div>

</div>

@endsection