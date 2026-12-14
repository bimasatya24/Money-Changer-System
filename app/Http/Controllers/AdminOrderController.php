<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminOrderController extends Controller
{
    /**
     * Menampilkan daftar pemesanan valas dengan filter & status.
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items', 'confirmer']);

        // 1. Filter Status
        if ($request->filled('status') && $request->status !== 'all') {
            if ($request->status === 'pending') {
                $query->where('status', 'pending');
            } elseif ($request->status === 'completed') {
                $query->whereIn('status', ['completed', 'sudah_diambil']);
            }
        }

        // 2. Filter Pencarian (Nama, KTP, NIK, No HP, ID)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('currency', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('ktp_name', 'like', "%{$search}%")
                         ->orWhere('nik', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%")
                         ->orWhere('ktp_address', 'like', "%{$search}%");
                  })
                  ->orWhereHas('items', function ($iq) use ($search) {
                      $iq->where('currency', 'like', "%{$search}%");
                  });
            });
        }

        // 3. Filter Jenis Transaksi (buy / sell)
        if ($request->filled('transaction_type') && $request->transaction_type !== 'all') {
            $type = $request->transaction_type;
            $query->where(function ($q) use ($type) {
                $q->where('transaction_type', $type)
                  ->orWhereHas('items', function ($iq) use ($type) {
                      $iq->where('transaction_type', $type);
                  });
            });
        }

        // 4. Filter Rentang Tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // 5. Filter Mata Uang
        if ($request->filled('currency') && $request->currency !== 'all') {
            $curr = $request->currency;
            $query->where(function ($q) use ($curr) {
                $q->where('currency', $curr)
                  ->orWhereHas('items', function ($iq) use ($curr) {
                      $iq->where('currency', $curr);
                  });
            });
        }

        // Statistik Counter
        $totalOrdersCount = Order::count();
        $pendingOrdersCount = Order::where('status', 'pending')->count();
        $completedOrdersCount = Order::whereIn('status', ['completed', 'sudah_diambil'])->count();
        $todayOrdersCount = Order::whereDate('created_at', today())->count();

        // Data Nilai Tukar Terkini untuk kalkulasi estimasi IDR
        $rates = Upload::all();

        // Ambil data dengan pagination
        $orders = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        // Perkaya data tiap pesanan dengan estimasi nominal IDR
        $orders->getCollection()->transform(function ($order) use ($rates) {
            $totalEstimatedIdr = 0;
            $hasItems = $order->items && $order->items->count() > 0;

            if ($hasItems) {
                foreach ($order->items as $item) {
                    $isBuy = $item->transaction_type === 'buy';
                    $pecahan = $item->pecahan ?? null;

                    $rateRow = $rates->first(function ($rate) use ($item, $pecahan) {
                        $matchCurrency = trim(strtoupper((string) $rate->MATA_UANG)) === trim(strtoupper((string) $item->currency));
                        if ($pecahan) {
                            return $matchCurrency && trim((string) $rate->PECAHAN) === trim((string) $pecahan);
                        }
                        return $matchCurrency;
                    });

                    $rate = $rateRow ? (float) ($isBuy ? $rateRow->JUAL : $rateRow->BELI) : 0;
                    $subtotal = round((float) $item->amount * $rate, 2);
                    $item->rate = $rate;
                    $item->subtotal_idr = $subtotal;
                    $totalEstimatedIdr += $subtotal;
                }
            } else {
                $isBuy = $order->transaction_type === 'buy';
                $rateRow = $rates->first(function ($rate) use ($order) {
                    return trim(strtoupper((string) $rate->MATA_UANG)) === trim(strtoupper((string) $order->currency));
                });
                $rate = $rateRow ? (float) ($isBuy ? $rateRow->JUAL : $rateRow->BELI) : 0;
                $totalEstimatedIdr = round((float) $order->amount * $rate, 2);
            }

            $order->total_estimated_idr = $totalEstimatedIdr;
            return $order;
        });

        // Daftar unik mata uang yang tersedia di sistem untuk filter dropdown
        $availableCurrencies = Upload::select('MATA_UANG')->distinct()->pluck('MATA_UANG');

        return view('admin.orders.index', compact(
            'orders',
            'totalOrdersCount',
            'pendingOrdersCount',
            'completedOrdersCount',
            'todayOrdersCount',
            'availableCurrencies'
        ));
    }

    /**
     * Konfirmasi bahwa pesanan valas telah diambil oleh pelanggan.
     */
    public function confirmPickup(Request $request, Order $order)
    {
        $validated = $request->validate([
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $order->update([
            'status' => 'completed',
            'picked_up_at' => now(),
            'confirmed_by' => Auth::id(),
            'admin_notes' => $validated['admin_notes'] ?? $order->admin_notes,
        ]);

        $customerName = $order->user->ktp_name ?? $order->user->name ?? 'Pelanggan';

        return redirect()->back()->with('success', "Pesanan #{$order->id} ({$customerName}) berhasil dikonfirmasi telah diambil!");
    }

    /**
     * Membatalkan status pengambilan (kembalikan ke pending) jika terjadi kekeliruan klik.
     */
    public function undoPickup(Order $order)
    {
        $order->update([
            'status' => 'pending',
            'picked_up_at' => null,
            'confirmed_by' => null,
        ]);

        return redirect()->back()->with('info', "Status pesanan #{$order->id} dikembalikan ke 'Menunggu Pengambilan'.");
    }

    /**
     * Cetak bukti pengambilan valas / struk serah terima pesanan.
     */
    public function printReceipt(Order $order)
    {
        $order->load(['user', 'items', 'confirmer']);
        $rates = Upload::all();

        $totalEstimatedIdr = 0;
        foreach ($order->items as $item) {
            $isBuy = $item->transaction_type === 'buy';
            $pecahan = $item->pecahan ?? null;

            $rateRow = $rates->first(function ($rate) use ($item, $pecahan) {
                $matchCurrency = trim(strtoupper((string) $rate->MATA_UANG)) === trim(strtoupper((string) $item->currency));
                if ($pecahan) {
                    return $matchCurrency && trim((string) $rate->PECAHAN) === trim((string) $pecahan);
                }
                return $matchCurrency;
            });

            $rate = $rateRow ? (float) ($isBuy ? $rateRow->JUAL : $rateRow->BELI) : 0;
            $subtotal = round((float) $item->amount * $rate, 2);
            $item->rate = $rate;
            $item->subtotal_idr = $subtotal;
            $totalEstimatedIdr += $subtotal;
        }

        $order->total_estimated_idr = $totalEstimatedIdr;

        return view('admin.orders.print', compact('order'));
    }
}
