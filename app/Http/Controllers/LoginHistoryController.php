<?php

namespace App\Http\Controllers;

use App\Models\LoginHistory;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LoginHistoryController extends Controller
{

    public function index(Request $request)
    {
        // ✅ Auto-expire login yang sudah lebih dari 2 jam tanpa logout
        LoginHistory::whereNull('logout_at')
            ->where('login_at', '<', Carbon::now()->subHours(2))
            ->update(['logout_at' => Carbon::now()]);

        $filter   = $request->input('filter', 'today');
        $dateFrom = $request->input('date_from');
        $dateTo   = $request->input('date_to');

        if ($filter === 'today') {
            $from  = Carbon::today()->startOfDay();
            $to    = Carbon::today()->endOfDay();
            $label = 'Hari Ini';
        } elseif ($filter === 'week') {
            $from  = Carbon::now()->subDays(6)->startOfDay();
            $to    = Carbon::now()->endOfDay();
            $label = '7 Hari Terakhir';
        } elseif ($filter === 'month') {
            $from  = Carbon::now()->startOfMonth();
            $to    = Carbon::now()->endOfMonth();
            $label = 'Bulan Ini';
        } elseif ($filter === 'custom' && $dateFrom && $dateTo) {
            $from  = Carbon::parse($dateFrom)->startOfDay();
            $to    = Carbon::parse($dateTo)->endOfDay();
            $label = $dateFrom . ' s/d ' . $dateTo;
        } else {
            $from  = Carbon::today()->startOfDay();
            $to    = Carbon::today()->endOfDay();
            $label = 'Hari Ini';
        }

        $histories = LoginHistory::with('user')
            ->whereBetween('login_at', [$from, $to])
            ->orderBy('login_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        $range = [
            'filter'    => $filter,
            'label'     => $label,
            'date_from' => $dateFrom,
            'date_to'   => $dateTo,
        ];

        return view('login-history', compact('histories', 'range'));
    }

}