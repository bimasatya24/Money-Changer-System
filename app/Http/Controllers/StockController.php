<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\Currency;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    public function index()
    {
        // Mengambil data stok beserta informasi mata uangnya
        $stocks = Stock::with('currency')->get();
        // Mengambil seluruh mata uang untuk mendukung form koreksi stok
        $currencies = Currency::orderBy('code', 'asc')->get();

        return view('stocks.index', compact('stocks', 'currencies'));
    }

    /**
     * Memperbarui nominal stok fisik secara manual oleh Admin.
     * Menggunakan angka bulat tanpa desimal.
     */
    public function update(Request $request)
    {
        $request->validate([
            'currency_id' => 'required|exists:currencies,id',
            'amount' => 'required|integer|min:0', // Jumlah stok baru wajib bulat positif
            'avg_cost' => 'required|numeric|min:0', // Penyesuaian modal rata-rata baru (jika diperlukan)
        ]);

        return DB::transaction(function () use ($request) {
            $stock = Stock::query()->where('currency_id', $request->currency_id)->firstOrFail();

            // 1. Kosongkan sisa stok untuk semua batch (pembelian) lama mata uang ini
            Transaction::where('currency_id', $request->currency_id)
                ->where('type', 'buy')
                ->where('amount_remaining', '>', 0)
                ->update(['amount_remaining' => 0]);

            // 2. Jika nominal baru > 0, buat transaksi buy penyesuaian baru sebagai batch tunggal aktif
            if ($request->amount > 0) {
                Transaction::create([
                    'user_id' => Auth::id(),
                    'currency_id' => $request->currency_id,
                    'type' => 'buy',
                    'amount' => $request->amount,
                    'amount_remaining' => $request->amount,
                    'is_adjustment' => true,
                    'rate' => $request->avg_cost,
                    'total_idr' => $request->amount * $request->avg_cost,
                    'profit' => 0,
                    'payment_method' => 'cash',
                    'payment_status' => 'success',
                ]);
            }

            // 3. Update stok fisik dan modal rata-rata di database
            $stock->update([
                'amount' => $request->amount,
                'avg_cost' => $request->avg_cost,
            ]);

            return redirect()->route('stocks.index')
                             ->with('success', 'Stok mata uang berhasil disesuaikan secara manual oleh Admin dan antrean FIFO telah di-reset.');
        });
    }

    /**
     * Menambahkan data mata uang (Valas) baru.
     */
    public function storeCurrency(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:10|unique:currencies,code',
            'name' => 'required|string|max:255',
        ]);

        return DB::transaction(function () use ($request) {
            $currency = Currency::create([
                'code' => strtoupper($request->code),
                'name' => $request->name,
            ]);

            // Inisialisasi stok fisik dengan 0
            Stock::create([
                'currency_id' => $currency->id,
                'amount' => 0,
                'avg_cost' => 0,
            ]);

            return redirect()->route('stocks.index')
                             ->with('success', 'Valas baru berhasil ditambahkan.');
        });
    }

    /**
     * Menampilkan dan mencetak laporan mutasi stok.
     */
    public function report(Request $request)
    {
        $date = $request->input('date', date('Y-m-d'));
        $type = $request->input('type', 'Harian');

        $carbonDate = \Carbon\Carbon::parse($date);
        if ($type === 'Mingguan') {
            $startDate = $carbonDate->copy()->startOfWeek();
            $endDate = $carbonDate->copy()->endOfWeek();
        } elseif ($type === 'Bulanan') {
            $startDate = $carbonDate->copy()->startOfMonth();
            $endDate = $carbonDate->copy()->endOfMonth();
        } else {
            $startDate = $carbonDate->copy()->startOfDay();
            $endDate = $carbonDate->copy()->endOfDay();
        }

        // Ambil semua mata uang
        $currencies = Currency::orderBy('code', 'asc')->get();
        $reportData = [];

        foreach ($currencies as $currency) {
            // Transaksi pada rentang tanggal tersebut
            $transactions = Transaction::where('currency_id', $currency->id)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->get();

            $masuk = $transactions->where('type', 'buy')->where('is_adjustment', false)->sum('amount');
            $keluar = $transactions->where('type', 'sell')->sum('amount');
            $ada_koreksi = $transactions->where('is_adjustment', true)->count() > 0;

            if ($masuk > 0 || $keluar > 0 || $ada_koreksi) {
                $reportData[] = [
                    'code' => $currency->code,
                    'masuk' => $masuk,
                    'keluar' => $keluar,
                    'koreksi' => $ada_koreksi ? 'Ya' : '-',
                ];
            }
        }

        return view('stocks.report', compact('date', 'type', 'startDate', 'endDate', 'reportData'));
    }
}
