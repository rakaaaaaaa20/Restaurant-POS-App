<?php

namespace App\Exports;

use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SalesReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{

    // Ambil data penjualan per produk 7 hari terakhir
    public function collection()
    {
        return TransactionDetail::with('product')
            ->whereHas('transaction', function ($query) {
                $query->where('created_at', '>=', now()->subDays(7));
            })
            ->select(
                'product_id',
                DB::raw('SUM(quantity) as total_sold'),
                DB::raw('SUM(quantity * price) as total_revenue')
            )
            ->groupBy('product_id')
            ->orderBy('total_sold', 'desc')
            ->get();
    }

    // Header kolom
    public function headings(): array
    {
        return [
            'Product Name',
            'Total Sold (qty)',
            'Total Revenue (Rp)'
        ];
    }

    // Mapping data ke kolom
    public function map($s): array
    {
        return [
            $s->product->name ?? 'Produk dihapus',
            $s->total_sold,
            $s->total_revenue
        ];
    }

    // Style header — bold dan background hijau
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType'   => 'solid',
                    'startColor' => ['rgb' => '90EE90']
                ]
            ]
        ];
    }

}