@extends('layouts.app')

@section('content')

<div class="dashboard-grid">

    <div class="card card-pink">
        <p>Total Produk</p>
        <h2 class="card-number">{{ $totalProducts }}</h2>
    </div>

    <div class="card card-white">
        <p>Total Transaksi</p>
        <h2 class="card-number">{{ $totalTransactions }}</h2>
    </div>

    <div class="card card-pink">
        <p>Total Pendapatan</p>
        <h2 class="card-number">
            Rp {{ number_format($totalRevenue, 0, ',', '.') }}
        </h2>
    </div>

    <div class="card card-white">
        <p>Produk Terjual</p>
        <h2 class="card-number">{{ $totalSold }}</h2>
    </div>

</div>


<div class="quick-actions">

    <a href="/transactions" class="action-pink">
        Transaksi Baru
    </a>

    <a href="/products" class="action-pink">
        Lihat Produk
    </a>

    <a href="/salesreport" class="action-pink">
        Lihat Laporan
    </a>

    <a href="/reports" class="action-pink">
        Riwayat Transaksi
    </a>

</div>


<div class="dashboard-charts">

    <!-- CHART 1 -->
    <div class="chart-box">

        <h3 class="chart-title">
            Grafik Penjualan (30 Hari Terakhir)
        </h3>

        <div class="chart-wrapper">
            <canvas id="salesChart"></canvas>
        </div>

    </div>


    <!-- CHART 2 -->
    <div class="chart-box">

        <h3 class="chart-title">
            Top 5 Produk Terlaris
        </h3>

        <div class="chart-wrapper pie-wrapper">
            <canvas id="topProductChart"></canvas>
        </div>

    </div>


    <!-- TARGET -->
    <div class="chart-box target-box">

        <h3 class="chart-title">
            Target Pendapatan Bulan Ini
        </h3>

        <div class="target-content">

            <div class="target-price">
                Rp {{ number_format($monthlyTarget,0,',','.') }}
            </div>

            <div class="target-progress">

                <div class="target-bar">

                    <div
                        class="target-fill"
                        style="width: {{ $targetPercent }}%">
                    </div>

                </div>

                <div class="target-percent">
                    {{ $targetPercent }}%
                </div>

            </div>

            <div class="target-current">

                Rp {{ number_format($currentRevenue,0,',','.') }}

                tercapai

            </div>

        </div>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

/* ===================================================== */
/* ================= CHART 1 ============================ */
/* ===================================================== */

new Chart(document.getElementById('salesChart'), {

    type: 'line',

    data: {

        labels: @json($labels),

        datasets: [{

            label: 'Pendapatan',

            data: @json($data),

            borderColor: '#ec4899',

            backgroundColor: 'rgba(236,72,153,0.15)',

            fill: true,

            tension: 0.4,

            pointRadius: 3,

            pointBackgroundColor: '#ec4899'
        }]
    },

    options: {

        responsive: true,

        plugins: {
            legend: {
                display: false
            }
        },

        scales: {
            y: {
                ticks: {
                    callback: val =>
                        'Rp ' + val.toLocaleString('id-ID')
                }
            }
        }
    }
})



/* ===================================================== */
/* ================= TOP PRODUK ========================= */
/* ===================================================== */

var topLabels = @json($topProductLabels ?? []);
var topData   = @json($topProductData ?? []);

if(topLabels.length > 0){

    new Chart(document.getElementById('topProductChart'), {

        type: 'doughnut',

        data: {

            labels: topLabels,

            datasets: [{

                data: topData,

                backgroundColor: [
                    '#ec4899',
                    '#f472b6',
                    '#fb7185',
                    '#e879f9',
                    '#a78bfa'
                ],

                borderColor: '#fff',

                borderWidth: 2
            }]
        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            cutout: '55%',

            plugins: {

                legend: {

                    position: 'bottom',

                    labels: {

                        color: '#111',

                        font: {
                            size: 13,
                            weight: '600'
                        }
                    }
                }
            }
        }
    })
}

</script>

@endsection