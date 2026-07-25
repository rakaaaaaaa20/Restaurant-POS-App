@extends('layouts.app')

@section('content')

<div class="payment-page">

<div id="pink-alert" class="pink-alert">
Pembayaran berhasil!
</div>

<h2 class="payment-title">
Konfirmasi Pesanan
</h2>

<div class="payment-wrapper">


<!-- ================= ORDER ================= -->

<div class="payment-order">

    <div class="customer-info">
        Customer : {{ session('customer_name') }} <br>
        Table    : {{ session('table_number') }} <br>
        People   : {{ session('people_count') }}
    </div>

    <h3 class="payment-subtitle">Pesanan</h3>

    <ul class="payment-list">
        @foreach($items as $item)
        <li>
            <span>{{ $item['name'] }} x{{ $item['quantity'] }}</span>
            <span>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
        </li>
        @endforeach
    </ul>

    <div class="payment-total">
        Total : Rp {{ number_format($total, 0, ',', '.') }}
    </div>

</div>


<!-- ================= PAYMENT METHOD ================= -->

<div class="payment-method-box">

    <h3 class="payment-subtitle">Metode Pembayaran</h3>

    <div class="payment-methods">

        @foreach($paymentMethods as $method)
        <label class="method-card">
            <input type="radio" name="payment_method"
                value="{{ $method->code }}"
                {{ $loop->first ? 'checked' : '' }}>
            <span>
                @if(str_starts_with($method->icon, 'img:'))
                    <img src="{{ asset(substr($method->icon, 4)) }}"
                        style="width:24px;height:24px;object-fit:contain;vertical-align:middle">
                @else
                    {{ $method->icon }}
                @endif
                {{ $method->name }}
            </span>
        </label>
        @endforeach

    </div>

    <button id="finish-payment" class="finish-payment-btn">
        Selesaikan Pembayaran
    </button>

</div>


</div>
</div>


<script>

document.getElementById("finish-payment").addEventListener("click", function(){

    const btn = this
    btn.disabled    = true
    btn.textContent = "Memproses..."

    const method = document.querySelector('input[name="payment_method"]:checked').value

    const items = @json($items).map(item => ({
        product_id : item.product_id,
        quantity   : item.quantity
    }))

    fetch("/checkout", {
        method  : "POST",
        headers : {
            "Content-Type"  : "application/json",
            "X-CSRF-TOKEN"  : "{{ csrf_token() }}"
        },
        body : JSON.stringify({
            items          : items,
            payment_method : method
        })
    })
    .then(res => {
        if(!res.ok){
            return res.text().then(text => {
                let msg = "Server error " + res.status
                try {
                    const json = JSON.parse(text)
                    msg = json.message || msg
                } catch(e) {
                    if(res.status === 401) msg = "Sesi habis, silakan login ulang"
                    else if(res.status === 404) msg = "Route tidak ditemukan"
                    else if(res.status === 422) msg = "Data tidak valid"
                    else if(res.status === 500) msg = "Server error, cek Laravel log"
                }
                throw new Error(msg)
            })
        }
        return res.json()
    })
    .then(data => {

        const alertBox = document.getElementById("pink-alert")
        alertBox.classList.add("show")

        printReceipt(data.transaction)

        setTimeout(() => {
            alertBox.classList.remove("show")
            window.location = "/products"
        }, 2500)

    })
    .catch(err => {
        alert("Gagal: " + err.message)
        btn.disabled    = false
        btn.textContent = "Selesaikan Pembayaran"
    })

})


/* ================= PRINT RECEIPT ================= */

function printReceipt(transaction){

    var now = new Date()
    var tgl = now.toLocaleDateString('id-ID', {
        weekday : 'long',
        year    : 'numeric',
        month   : 'long',
        day     : 'numeric'
    })
    var jam = now.toLocaleTimeString('id-ID', {
        hour   : '2-digit',
        minute : '2-digit',
        second : '2-digit'
    })

    var receipt = `
        <div style="font-family:'Courier New',monospace;width:300px;margin:auto;padding:16px">

            {{-- HEADER --}}
            <div style="text-align:center;margin-bottom:8px">
                <div style="font-size:18px;font-weight:bold">POS Butterfly Cafe</div>
                <div style="font-size:12px;color:#555">Jl. Contoh No. 123, Kota</div>
                <div style="font-size:12px;color:#555">Telp: 08xx-xxxx-xxxx</div>
            </div>

            <div style="border-top:1px dashed #000;margin:8px 0"></div>

            {{-- INFO TRANSAKSI --}}
            <div style="font-size:12px;margin-bottom:8px">
                <div style="display:flex;justify-content:space-between">
                    <span>No. Transaksi</span>
                    <span>#${String(transaction.id).padStart(5,'0')}</span>
                </div>
                <div style="display:flex;justify-content:space-between">
                    <span>Tanggal</span>
                    <span>${tgl}</span>
                </div>
                <div style="display:flex;justify-content:space-between">
                    <span>Jam</span>
                    <span>${jam}</span>
                </div>
                <div style="display:flex;justify-content:space-between">
                    <span>Kasir</span>
                    <span>{{ auth()->user()->name }}</span>
                </div>
            </div>

            <div style="border-top:1px dashed #000;margin:8px 0"></div>

            {{-- INFO CUSTOMER --}}
            <div style="font-size:12px;margin-bottom:8px">
                <div style="display:flex;justify-content:space-between">
                    <span>Customer</span>
                    <span>${transaction.customer_name ?? '-'}</span>
                </div>
                <div style="display:flex;justify-content:space-between">
                    <span>Meja</span>
                    <span>${transaction.table_number ?? '-'}</span>
                </div>
                <div style="display:flex;justify-content:space-between">
                    <span>Jumlah Orang</span>
                    <span>${transaction.people_count ?? '-'}</span>
                </div>
            </div>

            <div style="border-top:1px dashed #000;margin:8px 0"></div>

            {{-- ITEM PESANAN --}}
            <div style="font-size:12px;margin-bottom:8px">
    `

    transaction.details.forEach(function(item) {
        var subtotal = item.price * item.quantity
        receipt += `
                <div style="margin-bottom:4px">
                    <div>${item.product.name}</div>
                    <div style="display:flex;justify-content:space-between;color:#555">
                        <span>${item.quantity} x Rp ${Number(item.price).toLocaleString('id-ID')}</span>
                        <span>Rp ${Number(subtotal).toLocaleString('id-ID')}</span>
                    </div>
                </div>
        `
    })

    receipt += `
            </div>

            <div style="border-top:1px dashed #000;margin:8px 0"></div>

            {{-- TOTAL --}}
            <div style="font-size:13px;margin-bottom:8px">
                <div style="display:flex;justify-content:space-between;font-weight:bold;font-size:15px">
                    <span>TOTAL</span>
                    <span>Rp ${Number(transaction.total_price).toLocaleString('id-ID')}</span>
                </div>
                <div style="display:flex;justify-content:space-between;margin-top:4px">
                    <span>Metode Bayar</span>
                    <span style="text-transform:uppercase">${transaction.payment_method}</span>
                </div>
            </div>

            <div style="border-top:1px dashed #000;margin:8px 0"></div>

            {{-- FOOTER --}}
            <div style="text-align:center;font-size:11px;color:#555;margin-top:8px">
                <div>Terima kasih telah berkunjung!</div>
                <div>Sampai jumpa kembali 🦋</div>
            </div>

        </div>
    `

    var printWindow = window.open("", "", "width=400,height=700")
    printWindow.document.write(receipt)
    printWindow.document.close()
    printWindow.print()

}

</script>

@endsection