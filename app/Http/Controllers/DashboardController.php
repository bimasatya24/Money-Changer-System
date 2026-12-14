<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil tanggal hari ini
        $today = Carbon::today();

        // Mengambil semua transaksi hari ini
        $transactionsToday = Transaction::whereDate('created_at', $today);

        // Menghitung metrik (Berupa angka bulat)
        $totalTrxCount = (clone $transactionsToday)->count();
        $totalBuyIdr = (clone $transactionsToday)->where('type', 'buy')->sum('total_idr');
        $totalSellIdr = (clone $transactionsToday)->where('type', 'sell')->sum('total_idr');

        // Laba hanya dihitung dari transaksi penjualan (Sell)
        $totalProfit = (clone $transactionsToday)->where('type', 'sell')->sum('profit');

        // Mengambil 5 transaksi terakhir untuk ditampilkan di tabel
        $latestTransactions = Transaction::with(['currency', 'user'])
                                ->orderBy('created_at', 'desc')
                                ->take(5)
                                ->get();

        return view('dashboard', compact(
            'totalTrxCount',
            'totalBuyIdr',
            'totalSellIdr',
            'totalProfit',
            'latestTransactions'
        ));
    }
}
