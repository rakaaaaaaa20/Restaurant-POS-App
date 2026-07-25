@extends('layouts.app')

@section('content')

<div class="products-page">

<!-- ================= DRINKS ================= -->

<h2 class="product-section-title">Drinks & Coffee</h2>

<div class="product-grid">

@foreach($drinks as $product)

<div class="product-card {{ $product->stock == 0 ? 'out-stock' : '' }}"
    data-id="{{ $product->id }}"
    data-name="{{ $product->name }}"
    data-price="{{ (int)$product->price }}"> {{-- ✅ FIX FLOAT --}}

    <span class="stock-badge">
        Stock: {{ $product->stock }}
    </span>

    <div class="product-image">
        @if($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
        @else
            <img src="https://via.placeholder.com/120">
        @endif
    </div>

    <h4 class="product-name">{{ $product->name }}</h4>

    <div class="product-price">
        Rp {{ number_format($product->price,0,',','.') }}
    </div>

    <div class="product-qty">
        <button class="qty-btn minus">-</button>
        <span class="qty-number">0</span>
        <button class="qty-btn plus" {{ $product->stock == 0 ? 'disabled' : '' }}>+</button>
    </div>

</div>

@endforeach

</div>


<!-- ================= FOOD ================= -->

<h2 class="product-section-title food-title">Food & Beverages</h2>

<div class="product-grid">

@foreach($foods as $product)

<div class="product-card {{ $product->stock == 0 ? 'out-stock' : '' }}"
    data-id="{{ $product->id }}"
    data-name="{{ $product->name }}"
    data-price="{{ (int)$product->price }}"> {{-- ✅ FIX FLOAT --}}

    <span class="stock-badge">
        Stock: {{ $product->stock }}
    </span>

    <div class="product-image">
        @if($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
        @else
            <img src="https://via.placeholder.com/120">
        @endif
    </div>

    <h4 class="product-name">{{ $product->name }}</h4>

    <div class="product-price">
        Rp {{ number_format($product->price,0,',','.') }}
    </div>

    <div class="product-qty">
        <button class="qty-btn minus">-</button>
        <span class="qty-number">0</span>
        <button class="qty-btn plus" {{ $product->stock == 0 ? 'disabled' : '' }}>+</button>
    </div>

</div>

@endforeach

</div>


<!-- ================= MINI CART ================= -->

<div class="mini-cart">
<span>Item: <strong id="mini-total-product">0</strong></span>
<span>Rp <strong id="mini-total-price">0</strong></span>
</div>


<!-- ================= PAYMENT BAR ================= -->

<div class="payment-bar">

<div class="payment-info">
Produk dipilih: <strong id="total-product">0</strong>
</div>

<ul id="cart-list"></ul>

<div class="payment-info">
Total: <strong id="total-price">Rp 0</strong>
</div>

<button class="payment-btn">
Lanjut Pembayaran
</button>

</div>

</div>



<script>

document.addEventListener("DOMContentLoaded", function(){

let cart = {}
let total = 0

const totalProduct = document.getElementById("total-product")
const totalPrice   = document.getElementById("total-price")
const miniTotalProduct = document.getElementById("mini-total-product")
const miniTotalPrice   = document.getElementById("mini-total-price")
const cartList = document.getElementById("cart-list")


/* ================= TAMBAH PRODUK ================= */

document.querySelectorAll(".plus").forEach(btn => {

    btn.addEventListener("click", function(){

        let card  = this.closest(".product-card")
        let id    = card.dataset.id
        let name  = card.dataset.name

        // ✅ FIX: pastikan integer
        let price = parseInt(card.dataset.price) || 0

        let qtyText = card.querySelector(".qty-number")
        let qty     = parseInt(qtyText.innerText) || 0

        qty++
        qtyText.innerText = qty

        if(!cart[id]){
            cart[id] = {
                product_id : id,
                name       : name,
                price      : price,
                quantity   : 0
            }
        }

        cart[id].quantity++
        total += price

        renderCart()

    })

})


/* ================= KURANGI PRODUK ================= */

document.querySelectorAll(".minus").forEach(btn => {

    btn.addEventListener("click", function(){

        let card  = this.closest(".product-card")
        let id    = card.dataset.id

        let price = parseInt(card.dataset.price) || 0

        let qtyText = card.querySelector(".qty-number")
        let qty     = parseInt(qtyText.innerText) || 0

        if(qty > 0){

            qty--
            qtyText.innerText = qty

            if(cart[id]){
                cart[id].quantity--

                if(cart[id].quantity <= 0){
                    delete cart[id]
                }
            }

            total -= price

            renderCart()

        }

    })

})


/* ================= RENDER CART ================= */

function renderCart(){

    cartList.innerHTML = ""

    let itemCount = 0

    Object.values(cart).forEach(item => {

        let li = document.createElement("li")
        li.innerText = item.name + " x" + item.quantity
        cartList.appendChild(li)

        itemCount += item.quantity

    })

    // ✅ FIX INTI: rounding total
    let safeTotal = Math.round(total)

    totalProduct.innerText       = itemCount
    miniTotalProduct.innerText   = itemCount
    totalPrice.innerText         = "Rp " + safeTotal.toLocaleString('id-ID')
    miniTotalPrice.innerText     = safeTotal.toLocaleString('id-ID')

}


/* ================= LANJUT PAYMENT ================= */

document.querySelector(".payment-btn").addEventListener("click", function(){

    let items = Object.values(cart)

    if(items.length == 0){
        alert("Pilih produk dulu!")
        return
    }

    const form = document.createElement("form")
    form.method = "POST"
    form.action = "/payment"

    const csrf = document.createElement("input")
    csrf.type  = "hidden"
    csrf.name  = "_token"
    csrf.value = "{{ csrf_token() }}"
    form.appendChild(csrf)

    const itemsInput = document.createElement("input")
    itemsInput.type  = "hidden"
    itemsInput.name  = "items"
    itemsInput.value = JSON.stringify(items)
    form.appendChild(itemsInput)

    document.body.appendChild(form)
    form.submit()

})

})

</script>

@endsection