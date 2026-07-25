<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{

    // Ambil data transaksi 7 hari terakhir beserta detailnya
    public function collection()
    {
        return Transaction::with('details.product')
            ->where('created_at', '>=', now()->subDays(7))
            ->orderBy('created_at', 'desc')
            ->get();
    }

    // Header kolom di baris pertama Excel
    public function headings(): array
    {
        return [
            'ID',
            'Customer',
            'Table',
            'People',
            'Items',
            'Payment Method',
            'Total (Rp)',
            'Date'
        ];
    }

    // Mapping tiap baris data ke kolom Excel
    public function map($trx): array
    {
        // Gabungkan semua item jadi satu string
        // Contoh: "Espresso x1, Croissant x2"
        $items = $trx->details->map(function ($d) {
            return $d->product->name . ' x' . $d->quantity;
        })->implode(', ');

        return [
            $trx->id,
            $trx->customer_name  ?? '-',
            $trx->table_number   ?? '-',
            $trx->people_count   ?? '-',
            $items,
            $trx->payment_method,
            $trx->total_price,
            $trx->created_at->format('d M Y H:i')
        ];
    }

    // Style header — bold dan background kuning
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font'      => ['bold' => true],
                'fill'      => [
                    'fillType'   => 'solid',
                    'startColor' => ['rgb' => 'FFD700']
                ]
            ]
        ];
    }

}