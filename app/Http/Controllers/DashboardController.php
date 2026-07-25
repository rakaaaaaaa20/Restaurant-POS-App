<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        /* ================= CARD ================= */

        $totalProducts = Product::count();

        $startOfWeek = Carbon::now()->startOfWeek();

        $totalTransactions = Transaction::where(
            'created_at',
            '>=',
            $startOfWeek
        )->count();

        $totalRevenue = (int) Transaction::where(
            'created_at',
            '>=',
            $startOfWeek
        )->sum('total_price');

        $totalSold = (int) TransactionDetail::where(
            'created_at',
            '>=',
            $startOfWeek
        )->sum('quantity');


        /* ===================================================== */
        /* ================= CHART 1: PENJUALAN ================= */
        /* ===================================================== */

        $labels = [];
        $data   = [];

        for ($i = 29; $i >= 0; $i--) {

            $date = Carbon::now()->subDays($i);

            $labels[] = $date->format('d M');

            $data[] = (int) Transaction::whereDate(
                'created_at',
                $date
            )->sum('total_price');
        }


        /* ===================================================== */
        /* ===== CHART 2: TOP 5 PRODUK TERLARIS ================= */
        /* ===================================================== */

        $topProducts = TransactionDetail::with('product')
            ->select(
                'product_id',
                DB::raw('SUM(quantity) as total_sold')
            )
            ->whereHas('transaction', function($q) {
                $q->where(
                    'created_at',
                    '>=',
                    Carbon::now()->subDays(30)
                );
            })
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        $topProductLabels = $topProducts->map(function($t) {
            return optional($t->product)->name ?? 'Produk';
        })->toArray();

        $topProductData = $topProducts->pluck('total_sold')
            ->map(function($v) {
                return (int) $v;
            })
            ->toArray();


        /* ===================================================== */
        /* ===== TARGET PENDAPATAN BULAN INI =================== */
        /* ===================================================== */

        $monthlyTarget = 20000000;

        $currentRevenue = (int) Transaction::whereMonth(
            'created_at',
            Carbon::now()->month
        )->sum('total_price');

        $targetPercent = 0;

        if($monthlyTarget > 0){

            $targetPercent = min(
                100,
                round(($currentRevenue / $monthlyTarget) * 100)
            );
        }


        /* ================= RETURN VIEW ================= */

        return view('dashboard', compact(

            'totalProducts',
            'totalTransactions',
            'totalRevenue',
            'totalSold',

            // chart 1
            'labels',
            'data',

            // chart 2
            'topProductLabels',
            'topProductData',

            // target
            'monthlyTarget',
            'currentRevenue',
            'targetPercent'
        ));
    }
}