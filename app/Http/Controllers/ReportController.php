<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Stock;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Menampilkan laporan laba rugi dengan filter tanggal.
     */
    public function profitAndLoss(Request $request)
    {
        $startDateInput = $request->input('start_date', Carbon::today()->toDateString());
        $endDateInput = $request->input('end_date', Carbon::today()->toDateString());

        $startDate = Carbon::parse($startDateInput)->startOfDay();
        $endDate = Carbon::parse($endDateInput)->endOfDay();

        // Query transaksi dalam rentang tanggal
        $transactions = Transaction::with(['currency', 'user'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->get();

        // Rekapitulasi total
        $totalBuy = $transactions->where('type', 'buy')->sum('total_idr');
        $totalSell = $transactions->where('type', 'sell')->sum('total_idr');
        $totalProfit = $transactions->where('type', 'sell')->sum('profit');

        // Rekapitulasi per mata uang
        $currencyReports = Transaction::select(
            'currency_id',
            DB::raw("SUM(CASE WHEN type = 'buy' THEN amount ELSE 0 END) as total_buy_amount"),
            DB::raw("SUM(CASE WHEN type = 'buy' THEN total_idr ELSE 0 END) as total_buy_idr"),
            DB::raw("SUM(CASE WHEN type = 'sell' THEN amount ELSE 0 END) as total_sell_amount"),
            DB::raw("SUM(CASE WHEN type = 'sell' THEN total_idr ELSE 0 END) as total_sell_idr"),
            DB::raw("SUM(CASE WHEN type = 'sell' THEN profit ELSE 0 END) as total_profit")
        )
        ->whereBetween('created_at', [$startDate, $endDate])
        ->groupBy('currency_id')
        ->with('currency')
        ->get();

        return view('reports.profit_loss', compact(
            'transactions',
            'totalBuy',
            'totalSell',
            'totalProfit',
            'currencyReports',
            'startDateInput',
            'endDateInput'
        ));
    }

    /**
     * Mengatur ulang seluruh stok valas dan antrean FIFO menjadi 0.
     */
    public function resetStock()
    {
        DB::transaction(function () {
            // Reset tabel 'stocks'
            Stock::query()->update([
                'amount' => 0,
                'avg_cost' => 0
            ]);

            // Kosongkan 'amount_remaining' pada seluruh transaksi
            Transaction::query()->update([
                'amount_remaining' => 0
            ]);

            // Buat transaksi dummy adjustment dengan amount = 0 untuk setiap mata uang
            $currencies = \App\Models\Currency::all();
            foreach ($currencies as $currency) {
                Transaction::create([
                    'user_id' => \Illuminate\Support\Facades\Auth::id(),
                    'currency_id' => $currency->id,
                    'type' => 'buy',
                    'amount' => 0,
                    'amount_remaining' => 0,
                    'is_adjustment' => true,
                    'rate' => 0,
                    'total_idr' => 0,
                    'profit' => 0,
                    'payment_method' => 'cash',
                    'payment_status' => 'success',
                ]);
            }
        });

        return redirect()->route('stocks.index')
            ->with('success', 'Seluruh stok valas dan antrean FIFO berhasil di-reset menjadi 0!');
    }
}
