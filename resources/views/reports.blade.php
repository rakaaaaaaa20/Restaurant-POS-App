@extends('layouts.app')

@section('content')

<div class="container">

    {{-- HEADER --}}
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
        <div>
            <h1 class="title" style="margin-bottom:4px">
                {{ $isAdmin ? 'Riwayat Transaksi' : 'Transaksi Saya' }}
            </h1>
            @if(!$isAdmin)
            <p style="color:#aaa;font-size:13px;margin:0">
                Menampilkan transaksi yang Anda input saja
            </p>
            @endif
        </div>
        @if($isAdmin)
        <a href="/reports/export" class="export-btn">⬇ Export Excel</a>
        @endif
    </div>

    {{-- FILTER --}}
    <div class="filter-card">
        <form action="/reports" method="GET">

            <div class="filter-row">
                <span style="font-size:13px;color:#555;font-weight:500">Filter:</span>

                <button type="submit" name="filter" value="today"
                    class="filter-btn {{ $range['filter'] === 'today' ? 'active' : '' }}">
                    📅 Hari Ini
                </button>

                <button type="submit" name="filter" value="week"
                    class="filter-btn {{ $range['filter'] === 'week' ? 'active' : '' }}">
                    📆 7 Hari Terakhir
                </button>

                @if($isAdmin)
                {{-- Filter tambahan khusus admin --}}
                <button type="submit" name="filter" value="month"
                    class="filter-btn {{ $range['filter'] === 'month' ? 'active' : '' }}">
                    🗓 Bulan Ini
                </button>

                <div class="filter-custom">
                    <input type="date" name="date_from"
                        value="{{ $range['date_from'] }}"
                        class="filter-date">
                    <span style="color:#aaa">s/d</span>
                    <input type="date" name="date_to"
                        value="{{ $range['date_to'] }}"
                        class="filter-date">
                    <button type="submit" name="filter" value="custom"
                        class="filter-btn {{ $range['filter'] === 'custom' ? 'active' : '' }}">
                        🔍 Cari
                    </button>
                </div>
                @endif

            </div>

        </form>
    </div>

    {{-- SUMMARY --}}
    <div class="summary" style="margin:20px 0">

        <div class="card">
            <h3>Total Pendapatan</h3>
            <p>Rp {{ number_format($total_revenue, 0, ',', '.') }}</p>
            <small style="color:#aaa">{{ $range['label'] }}</small>
        </div>

        <div class="card">
            <h3>Total Transaksi</h3>
            <p>{{ $total_transactions }}</p>
            <small style="color:#aaa">{{ $range['label'] }}</small>
        </div>

    </div>

    {{-- LIST --}}
    <h2 class="section-title">Transaksi — {{ $range['label'] }}</h2>

    <div class="transaction-list">

        @forelse ($transactions as $trx)

        <div class="transaction-card">

            <div class="trx-header">
                <h4 class="trx-customer">{{ $trx->customer_name ?? '-' }}</h4>
                <span class="trx-date">{{ $trx->created_at->format('d M Y H:i') }}</span>
            </div>

            <div class="trx-meta">
                <div class="trx-meta-item">
                    <span class="trx-meta-label">Meja</span>
                    <span class="trx-meta-value">{{ $trx->table_number ?? '-' }}</span>
                </div>
                <div class="trx-meta-item">
                    <span class="trx-meta-label">Orang</span>
                    <span class="trx-meta-value">{{ $trx->people_count ?? '-' }}</span>
                </div>
                <div class="trx-meta-item">
                    <span class="trx-meta-label">Pembayaran</span>
                    <span class="trx-meta-value" style="text-transform:uppercase">
                        {{ $trx->payment_method }}
                    </span>
                </div>
                @if($isAdmin)
                <div class="trx-meta-item">
                    <span class="trx-meta-label">Kasir</span>
                    <span class="trx-meta-value">{{ $trx->user->name ?? '-' }}</span>
                </div>
                @endif
                <div class="trx-meta-item">
                    <span class="trx-meta-label">Total</span>
                    <span class="trx-meta-value trx-total">
                        Rp {{ number_format($trx->total_price, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="trx-items">
                <div class="trx-items-header">
                    <span>Produk</span>
                    <span>Qty</span>
                    <span>Subtotal</span>
                </div>
                @foreach ($trx->details as $item)
                <div class="trx-item-row">
                    <span>{{ $item->product->name ?? 'Produk dihapus' }}</span>
                    <span>x{{ $item->quantity }}</span>
                    <span>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                </div>
                @endforeach
            </div>

        </div>

        @empty
        <div style="text-align:center;padding:60px;color:#aaa">
            <div style="font-size:48px">📭</div>
            <p>Tidak ada transaksi pada periode ini</p>
        </div>
        @endforelse

    </div>

</div>

@endsection