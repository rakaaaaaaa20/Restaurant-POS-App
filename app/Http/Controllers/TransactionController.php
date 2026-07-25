<?php

namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Exports\SalesReportExport;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class TransactionController extends Controller
{

    /* ================= HALAMAN TRANSAKSI ================= */

    public function transaction()
    {
        return view('transaction');
    }


    /* ================= SIMPAN DATA CUSTOMER ================= */

    public function storeCustomer(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'table_number'  => 'required|integer',
            'people_count'  => 'required|integer'
        ]);

        session([
            'customer_name' => $request->customer_name,
            'table_number'  => $request->table_number,
            'people_count'  => $request->people_count
        ]);

        return redirect('/products');
    }


    /* ================= HALAMAN PAYMENT ================= */

    public function paymentPage(Request $request)
    {
        $items = json_decode($request->input('items'), true) ?? [];

        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $paymentMethods = \App\Models\PaymentMethod::where('is_active', true)->get();

        return view('payment', [
            'items'          => $items,
            'total'          => $total,
            'paymentMethods' => $paymentMethods
        ]);
    }


    /* ================= SIMPAN TRANSAKSI ================= */

    public function store(Request $request)
    {
        $request->validate([
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'payment_method'     => 'required|string'
        ]);

        return DB::transaction(function () use ($request) {

            $total    = 0;
            $products = [];

            foreach ($request->items as $item) {

                $product = Product::findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    return response()->json([
                        'message' => 'Stok tidak cukup untuk produk ' . $product->name
                    ], 400);
                }

                $total += $product->price * $item['quantity'];

                $products[] = [
                    'product' => $product,
                    'qty'     => $item['quantity']
                ];
            }

            $transaction = Transaction::create([
                'user_id'        => auth()->id(),
                'customer_name'  => session('customer_name'),
                'table_number'   => session('table_number'),
                'people_count'   => session('people_count'),
                'total_price'    => $total,
                'payment_method' => $request->payment_method
            ]);

            foreach ($products as $item) {

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $item['product']->id,
                    'quantity'       => $item['qty'],
                    'price'          => $item['product']->price
                ]);

                $item['product']->decrement('stock', $item['qty']);
            }

            $transaction->load('details.product');

            return response()->json([
                'message'     => 'Transaksi berhasil',
                'transaction' => $transaction
            ], 201);

        });
    }


    /* ================= HELPER FILTER ================= */

    private function getDateRange(Request $request, $isAdmin = false)
    {
        $filter   = $request->input('filter', 'today');
        $dateFrom = $request->input('date_from');
        $dateTo   = $request->input('date_to');

        if ($isAdmin) {
            if ($filter === 'today') {
                return [
                    'from'      => Carbon::today()->startOfDay(),
                    'to'        => Carbon::today()->endOfDay(),
                    'label'     => 'Hari Ini',
                    'filter'    => 'today',
                    'date_from' => null,
                    'date_to'   => null,
                ];
            } elseif ($filter === 'week') {
                return [
                    'from'      => Carbon::now()->subDays(6)->startOfDay(),
                    'to'        => Carbon::now()->endOfDay(),
                    'label'     => '7 Hari Terakhir',
                    'filter'    => 'week',
                    'date_from' => null,
                    'date_to'   => null,
                ];
            } elseif ($filter === 'month') {
                return [
                    'from'      => Carbon::now()->startOfMonth(),
                    'to'        => Carbon::now()->endOfMonth(),
                    'label'     => 'Bulan Ini',
                    'filter'    => 'month',
                    'date_from' => null,
                    'date_to'   => null,
                ];
            } elseif ($filter === 'custom' && $dateFrom && $dateTo) {
                return [
                    'from'      => Carbon::parse($dateFrom)->startOfDay(),
                    'to'        => Carbon::parse($dateTo)->endOfDay(),
                    'label'     => $dateFrom . ' s/d ' . $dateTo,
                    'filter'    => 'custom',
                    'date_from' => $dateFrom,
                    'date_to'   => $dateTo,
                ];
            } else {
                return [
                    'from'      => Carbon::today()->startOfDay(),
                    'to'        => Carbon::today()->endOfDay(),
                    'label'     => 'Hari Ini',
                    'filter'    => 'today',
                    'date_from' => null,
                    'date_to'   => null,
                ];
            }
        } else {
            if ($filter === 'week') {
                return [
                    'from'      => Carbon::now()->subDays(6)->startOfDay(),
                    'to'        => Carbon::now()->endOfDay(),
                    'label'     => '7 Hari Terakhir',
                    'filter'    => 'week',
                    'date_from' => null,
                    'date_to'   => null,
                ];
            } else {
                return [
                    'from'      => Carbon::today()->startOfDay(),
                    'to'        => Carbon::today()->endOfDay(),
                    'label'     => 'Hari Ini',
                    'filter'    => 'today',
                    'date_from' => null,
                    'date_to'   => null,
                ];
            }
        }
    }


    /* ================= REPORT ================= */

    public function report(Request $request)
    {
        $isAdmin = auth()->user()->role === 'admin';
        $range   = $this->getDateRange($request, $isAdmin);

        $query = Transaction::with(['details.product', 'user'])
            ->whereBetween('created_at', [$range['from'], $range['to']])
            ->orderBy('created_at', 'desc');

        if (!$isAdmin) {
            $query->where('user_id', auth()->id());
        }

        $transactions       = $query->get();
        $total_revenue      = $transactions->sum('total_price');
        $total_transactions = $transactions->count();

        return view('reports', compact(
            'transactions',
            'total_revenue',
            'total_transactions',
            'range',
            'isAdmin'
        ));
    }

    public function exportReport(Request $request)
    {
        return Excel::download(
            new ReportExport(),
            'transaction-report-' . now()->format('d-m-Y') . '.xlsx'
        );
    }


    /* ================= SALES REPORT ================= */

    public function salesReport(Request $request)
    {
        $isAdmin = auth()->user()->role === 'admin';
        $range   = $this->getDateRange($request, $isAdmin);

        $sales = TransactionDetail::with('product')
            ->whereHas('transaction', function ($q) use ($range, $isAdmin) {
                $q->whereBetween('created_at', [$range['from'], $range['to']]);
                if (!$isAdmin) {
                    $q->where('user_id', auth()->id());
                }
            })
            ->select(
                'product_id',
                DB::raw('SUM(quantity) as total_sold'),
                DB::raw('SUM(quantity * price) as total_revenue')
            )
            ->groupBy('product_id')
            ->orderBy('total_sold', 'desc')
            ->get();

        return view('salesreport', compact(
            'sales',
            'range',
            'isAdmin'
        ));
    }

    public function exportSalesReport(Request $request)
    {
        return Excel::download(
            new SalesReportExport(),
            'sales-report-' . now()->format('d-m-Y') . '.xlsx'
        );
    }

}