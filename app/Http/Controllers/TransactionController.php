<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * Menampilkan riwayat transaksi dengan filter dan pencarian.
     */
    public function history(Request $request)
    {
        $query = Transaction::with(['currency', 'user']);

        // Filter berdasarkan jenis transaksi (buy/sell)
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter berdasarkan metode pembayaran
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Filter berdasarkan mata uang
        if ($request->filled('currency_id')) {
            $query->where('currency_id', $request->currency_id);
        }

        // Filter berdasarkan rentang tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Pencarian kasir atau ID transaksi
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Dapatkan data dengan pagination (15 data per halaman)
        $transactions = $query->selectRaw('
                COALESCE(receipt_no, id) as group_id,
                MAX(receipt_no) as receipt_no,
                MAX(id) as id,
                MAX(created_at) as created_at,
                type,
                payment_method,
                is_adjustment,
                MAX(user_id) as user_id,
                MAX(currency_id) as currency_id,
                SUM(total_idr) as total_idr,
                SUM(profit) as profit,
                SUM(amount) as amount,
                MAX(rate) as rate,
                MAX(payment_status) as payment_status,
                COUNT(*) as items_count
            ')
            ->groupBy('group_id', 'type', 'payment_method', 'is_adjustment')
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        // Load relations manually for the grouped results
        $transactions->getCollection()->transform(function ($item) {
            $item->user = \App\Models\User::find($item->user_id);
            if ($item->items_count == 1) {
                $item->currency = \App\Models\Currency::find($item->currency_id);
            }
            return $item;
        });

        $currencies = \App\Models\Currency::orderBy('code', 'asc')->get();

        return view('transactions.history', compact('transactions', 'currencies'));
    }

    /**
     * Menampilkan form pembelian valas.
     */
    public function createBuy()
    {
        // Mengambil semua mata uang dan diurutkan berdasarkan abjad
        $currencies = \App\Models\Currency::orderBy('code', 'asc')->get();

        return view('transactions.buy', compact('currencies'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'type' => 'required|in:buy,sell',
            'payment_method' => 'required|in:cash,transfer',
            'items' => 'required|array|min:1',
            'items.*.currency_id' => 'required|exists:currencies,id',
            'items.*.amount' => 'required|integer|min:1',
            'items.*.rate' => 'required|numeric|min:0.01',
        ]);

        return DB::transaction(function () use ($request) {
            // Buat Receipt No
            $receipt_no = 'TRX-' . date('YmdHis') . '-' . rand(100, 999);
            $last_transaction_id = null;

            foreach ($request->items as $item) {
                $stock = Stock::query()->where('currency_id', $item['currency_id'])->firstOrFail();
                $total_idr = $item['amount'] * $item['rate'];

                if ($request->type == 'buy') {
                    // Simpan Transaksi Beli dengan amount_remaining = amount
                    $transaction = Transaction::create([
                        'receipt_no' => $receipt_no,
                        'user_id' => Auth::id(),
                        'currency_id' => $item['currency_id'],
                        'type' => 'buy',
                        'amount' => $item['amount'],
                        'amount_remaining' => $item['amount'],
                        'rate' => $item['rate'],
                        'total_idr' => $total_idr,
                        'profit' => 0,
                        'payment_method' => $request->payment_method,
                        'payment_status' => 'success',
                    ]);

                    // Update Stok & Hitung Modal Rata-rata FIFO
                    $total_valas = Transaction::where('currency_id', $item['currency_id'])
                        ->where('type', 'buy')
                        ->where('amount_remaining', '>', 0)
                        ->sum('amount_remaining');

                    $total_idr_cost = Transaction::where('currency_id', $item['currency_id'])
                        ->where('type', 'buy')
                        ->where('amount_remaining', '>', 0)
                        ->selectRaw('SUM(amount_remaining * rate) as total')
                        ->value('total') ?? 0;

                    $new_avg_cost = ($total_valas > 0) ? ($total_idr_cost / $total_valas) : 0;

                    $stock->update([
                        'amount' => $total_valas,
                        'avg_cost' => round($new_avg_cost)
                    ]);
                    $last_transaction_id = $transaction->id;
                } else {
                    // LOGIKA PENJUALAN (FIFO)
                    if ($stock->amount < $item['amount']) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'items' => 'Stok tidak mencukupi untuk salah satu valas!'
                        ]);
                    }

                    $sell_amount = $item['amount'];
                    $remaining_to_sell = $sell_amount;
                    $profit_total = 0;

                    // Ambil batch pembelian (type = buy) tertua yang masih ada sisanya
                    $batches = Transaction::where('currency_id', $item['currency_id'])
                        ->where('type', 'buy')
                        ->where('amount_remaining', '>', 0)
                        ->orderBy('created_at', 'asc')
                        ->get();

                    foreach ($batches as $batch) {
                        if ($remaining_to_sell <= 0) break;

                        $match_amount = min($remaining_to_sell, $batch->amount_remaining);
                        $match_profit = ($item['rate'] - $batch->rate) * $match_amount;
                        $profit_total += $match_profit;

                        // Kurangi sisa persediaan pada batch tersebut
                        $batch->update([
                            'amount_remaining' => $batch->amount_remaining - $match_amount
                        ]);

                        $remaining_to_sell -= $match_amount;
                    }

                    // Jika masih ada sisa yang belum terjual
                    if ($remaining_to_sell > 0) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'items' => 'Discrepancy stok dalam antrean FIFO!'
                        ]);
                    }

                    // Simpan Transaksi Jual
                    $transaction = Transaction::create([
                        'receipt_no' => $receipt_no,
                        'user_id' => Auth::id(),
                        'currency_id' => $item['currency_id'],
                        'type' => 'sell',
                        'amount' => $item['amount'],
                        'amount_remaining' => 0,
                        'rate' => $item['rate'],
                        'total_idr' => $total_idr,
                        'profit' => $profit_total,
                        'payment_method' => $request->payment_method,
                        'payment_status' => $request->payment_method === 'transfer' ? 'pending' : 'success',
                    ]);

                    // Hitung ulang Modal Rata-rata FIFO pasca penjualan
                    $total_valas = Transaction::where('currency_id', $item['currency_id'])
                        ->where('type', 'buy')
                        ->where('amount_remaining', '>', 0)
                        ->sum('amount_remaining');

                    $total_idr_cost = Transaction::where('currency_id', $item['currency_id'])
                        ->where('type', 'buy')
                        ->where('amount_remaining', '>', 0)
                        ->selectRaw('SUM(amount_remaining * rate) as total')
                        ->value('total') ?? 0;

                    $new_avg_cost = ($total_valas > 0) ? ($total_idr_cost / $total_valas) : 0;

                    $stock->update([
                        'amount' => $total_valas,
                        'avg_cost' => round($new_avg_cost)
                    ]);
                    $last_transaction_id = $transaction->id;
                }
            }

            if (count($request->items) > 1) {
                return redirect()->route('transactions.history')
                    ->with('success', 'Transaksi multi-valas berhasil disimpan! No Resi: ' . $receipt_no);
            }

            return redirect()->route('transactions.show', $receipt_no)
                ->with('success', 'Transaksi berhasil disimpan!');
        });
    }

    /**
     * Menampilkan form penjualan valas.
     */
    public function createSell()
    {
        // Mengambil semua mata uang beserta stoknya dan diurutkan berdasarkan abjad
        $currencies = \App\Models\Currency::with('stock')->orderBy('code', 'asc')->get();

        return view('transactions.sell', compact('currencies'));
    }

    /**
     * Menampilkan struk/kwitansi transaksi tertentu.
     */
    public function show($id)
    {
        $transactions = Transaction::with(['currency', 'user'])
            ->where('receipt_no', $id)
            ->orWhere('id', $id)
            ->get();

        if ($transactions->isEmpty()) {
            abort(404);
        }

        return view('transactions.show', compact('transactions'));
    }

    /**
     * Menampilkan form edit transaksi (Admin only).
     */
    public function edit($id)
    {
        $transaction = Transaction::findOrFail($id);
        $currencies = \App\Models\Currency::orderBy('code', 'asc')->get();

        return view('transactions.edit', compact('transaction', 'currencies'));
    }

    /**
     * Memperbarui transaksi dan menghitung ulang FIFO serta stok (Admin only).
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'currency_id' => 'required|exists:currencies,id',
            'type' => 'required|in:buy,sell',
            'amount' => 'required|integer|min:1',
            'rate' => 'required|numeric|min:0.01',
        ]);

        return DB::transaction(function () use ($request, $id) {
            $transaction = Transaction::findOrFail($id);

            $oldCurrencyId = $transaction->currency_id;
            $oldType = $transaction->type;
            $oldAmount = $transaction->amount;

            $newCurrencyId = $request->currency_id;
            $newType = $request->type;
            $newAmount = $request->amount;
            $newRate = $request->rate;
            $newTotalIdr = $newAmount * $newRate;

            // Pastikan stok tidak menjadi negatif (total_buy >= total_sell)
            if ($oldCurrencyId == $newCurrencyId) {
                $totalBuy = Transaction::where('currency_id', $oldCurrencyId)
                    ->where('type', 'buy')
                    ->where('id', '!=', $id)
                    ->sum('amount') + ($newType == 'buy' ? $newAmount : 0);

                $totalSell = Transaction::where('currency_id', $oldCurrencyId)
                    ->where('type', 'sell')
                    ->where('id', '!=', $id)
                    ->sum('amount') + ($newType == 'sell' ? $newAmount : 0);

                if ($totalBuy < $totalSell) {
                    return back()->withErrors(['amount' => 'Transaksi tidak dapat diubah karena akan menyebabkan stok negatif (Stok: ' . ($totalBuy - ($totalSell - ($newType == 'sell' ? $newAmount : 0))) . ' valas tersedia)!']);
                }
            } else {
                // Mata uang lama kehilangan transaksi ini
                $totalBuyOld = Transaction::where('currency_id', $oldCurrencyId)
                    ->where('type', 'buy')
                    ->where('id', '!=', $id)
                    ->sum('amount');

                $totalSellOld = Transaction::where('currency_id', $oldCurrencyId)
                    ->where('type', 'sell')
                    ->where('id', '!=', $id)
                    ->sum('amount');

                if ($totalBuyOld < $totalSellOld) {
                    return back()->withErrors(['amount' => 'Transaksi tidak dapat memindahkan mata uang karena sisa transaksi di mata uang lama tidak mencukupi untuk menutupi penjualan yang sudah terjadi!']);
                }

                // Mata uang baru mendapatkan transaksi ini
                $totalBuyNew = Transaction::where('currency_id', $newCurrencyId)
                    ->where('type', 'buy')
                    ->where('id', '!=', $id)
                    ->sum('amount') + ($newType == 'buy' ? $newAmount : 0);

                $totalSellNew = Transaction::where('currency_id', $newCurrencyId)
                    ->where('type', 'sell')
                    ->where('id', '!=', $id)
                    ->sum('amount') + ($newType == 'sell' ? $newAmount : 0);

                if ($totalBuyNew < $totalSellNew) {
                    return back()->withErrors(['amount' => 'Stok mata uang baru tidak mencukupi untuk menampung transaksi penjualan ini!']);
                }
            }

            $transaction->update([
                'currency_id' => $newCurrencyId,
                'type' => $newType,
                'amount' => $newAmount,
                'rate' => $newRate,
                'total_idr' => $newTotalIdr,
            ]);

            // Hitung ulang FIFO untuk mata uang lama
            self::recalculateStock($oldCurrencyId);

            // Hitung ulang FIFO untuk mata uang baru jika berbeda
            if ($oldCurrencyId != $newCurrencyId) {
                self::recalculateStock($newCurrencyId);
            }

            return redirect()->route('transactions.history')
                ->with('success', 'Transaksi #' . $id . ' berhasil diperbarui dan antrean FIFO telah disesuaikan.');
        });
    }

    /**
     * Menghapus transaksi dan menghitung ulang FIFO serta stok (Admin only).
     */
    public function destroy($id)
    {
        return DB::transaction(function () use ($id) {
            $transaction = Transaction::findOrFail($id);
            $currencyId = $transaction->currency_id;

            // Validasi apakah penghapusan ini akan merusak antrean FIFO (stok negatif)
            $totalBuyAfter = Transaction::where('currency_id', $currencyId)
                ->where('type', 'buy')
                ->where('id', '!=', $id)
                ->sum('amount');

            $totalSellAfter = Transaction::where('currency_id', $currencyId)
                ->where('type', 'sell')
                ->where('id', '!=', $id)
                ->sum('amount');

            if ($transaction->type == 'buy' && $totalBuyAfter < $totalSellAfter) {
                return back()->withErrors(['error' => 'Transaksi pembelian tidak dapat dihapus karena mata uang ini telah terjual pada antrean FIFO. Kurangi/hapus transaksi penjualan terlebih dahulu.']);
            }

            $transaction->delete();

            // Hitung ulang FIFO untuk mata uang tersebut
            self::recalculateStock($currencyId);

            return redirect()->route('transactions.history')
                ->with('success', 'Transaksi #' . $id . ' berhasil dihapus dan antrean FIFO telah disesuaikan.');
        });
    }

    /**
     * Recalculates the FIFO queue and stock for a given currency.
     */
    public static function recalculateStock($currencyId)
    {
        DB::transaction(function () use ($currencyId) {
            // Get all transactions for this currency ordered by created_at and ID ascending
            $transactions = Transaction::where('currency_id', $currencyId)
                ->orderBy('created_at', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            $buyBatches = [];

            foreach ($transactions as $trx) {
                if ($trx->is_adjustment) {
                    // Manual adjustment zero out all preceding remaining amounts
                    foreach ($buyBatches as $batch) {
                        if ($batch->amount_remaining > 0) {
                            $batch->amount_remaining = 0;
                            $batch->save();
                        }
                    }
                    $buyBatches = [];

                    $trx->amount_remaining = $trx->amount;
                    $trx->profit = 0;
                    $trx->save();

                    if ($trx->amount > 0) {
                        $buyBatches[] = $trx;
                    }
                } elseif ($trx->type === 'buy') {
                    $trx->amount_remaining = $trx->amount;
                    $trx->profit = 0;
                    $trx->save();
                    $buyBatches[] = $trx;
                } else {
                    // type === 'sell'
                    $remainingToSell = $trx->amount;
                    $profitTotal = 0;

                    foreach ($buyBatches as $batch) {
                        if ($remainingToSell <= 0) {
                            break;
                        }
                        if ($batch->amount_remaining <= 0) {
                            continue;
                        }

                        $matchAmount = min($remainingToSell, $batch->amount_remaining);
                        $matchProfit = ($trx->rate - $batch->rate) * $matchAmount;
                        $profitTotal += $matchProfit;

                        $batch->amount_remaining -= $matchAmount;
                        $batch->save();

                        $remainingToSell -= $matchAmount;
                    }

                    $trx->amount_remaining = 0;
                    $trx->profit = $profitTotal;
                    $trx->save();
                }
            }

            // Update the Stock model for this currency
            $stock = Stock::where('currency_id', $currencyId)->first();
            if ($stock) {
                $totalValas = Transaction::where('currency_id', $currencyId)
                    ->where('type', 'buy')
                    ->where('amount_remaining', '>', 0)
                    ->sum('amount_remaining');

                $totalIdrCost = Transaction::where('currency_id', $currencyId)
                    ->where('type', 'buy')
                    ->where('amount_remaining', '>', 0)
                    ->selectRaw('SUM(amount_remaining * rate) as total')
                    ->value('total') ?? 0;

                $newAvgCost = ($totalValas > 0) ? ($totalIdrCost / $totalValas) : 0;

                $stock->update([
                    'amount' => $totalValas,
                    'avg_cost' => round($newAvgCost)
                ]);
            }
        });
    }

    /**
     * Memverifikasi pembayaran manual (mengubah status dari pending menjadi success).
     */
    public function verifyPayment($id)
    {
        $transactions = Transaction::where('receipt_no', $id)
            ->orWhere('id', $id)
            ->get();

        if ($transactions->isEmpty()) {
            return back()->withErrors(['error' => 'Transaksi tidak ditemukan.']);
        }

        foreach ($transactions as $transaction) {
            $transaction->update(['payment_status' => 'success']);
        }

        return redirect()->back()->with('success', 'Pembayaran berhasil diverifikasi.');
    }
}
