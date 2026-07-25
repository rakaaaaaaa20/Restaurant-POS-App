@extends('layouts.app')

@section('content')

<div class="container">

    {{-- HEADER --}}
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
        <div>
            <h1 class="title" style="margin-bottom:4px">Laporan Penjualan</h1>
            @if(!$isAdmin)
            <p style="color:#aaa;font-size:13px;margin:0">
                Menampilkan penjualan dari transaksi yang Anda input
            </p>
            @endif
        </div>
        @if($isAdmin)
        <a href="/salesreport/export" class="export-btn">⬇ Export Excel</a>
        @endif
    </div>

    {{-- FILTER --}}
    <div class="filter-card">
        <form action="/salesreport" method="GET">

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

    {{-- TABLE --}}
    <div class="table-card" style="margin-top:20px">

        <h3 style="margin-bottom:16px;color:#333">
            Penjualan Per Produk — {{ $range['label'] }}
        </h3>

        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>Total Terjual</th>
                    <th>Total Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $i => $s)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $s->product->name ?? 'Produk dihapus' }}</strong></td>
                    <td>{{ $s->total_sold }} pcs</td>
                    <td>Rp {{ number_format($s->total_revenue, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center;color:#aaa;padding:40px">
                        📭 Tidak ada data penjualan pada periode ini
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if($sales->count() > 0)
            <tfoot>
                <tr style="background:#fdf0f7;font-weight:600">
                    <td colspan="2" style="padding:12px 16px">Total Keseluruhan</td>
                    <td style="padding:12px 16px">{{ $sales->sum('total_sold') }} pcs</td>
                    <td style="padding:12px 16px">
                        Rp {{ number_format($sales->sum('total_revenue'), 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
            @endif
        </table>

    </div>

</div>

@endsection