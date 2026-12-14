<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Upload;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function ktp(Request $request)
    {
        $user = Auth::user();

        // Fitur Ingat Data Diri: Jika NIK & nama KTP sudah ada dan bukan mode edit (?edit=1), langsung ke order
        if (! empty($user->nik) && ! empty($user->ktp_name) && ! $request->has('edit')) {
            return redirect()->route('customer.order');
        }

        return view('customer.ktp', compact('user'));
    }

    public function saveKtp(Request $request)
    {
        $validated = $request->validate([
            'ktp_name' => ['required', 'string', 'max:255'],
<<<<<<< HEAD
<<<<<<< HEAD
            'nik' => ['required', 'digits:16', 'unique:users,nik,' . Auth::id()],
=======
            'nik' => ['required', 'digits:16', 'unique:users,nik,'.Auth::id()],
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
            'nik' => ['required', 'digits:16', 'unique:users,nik,'.Auth::id()],
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
            'phone' => ['required', 'string', 'max:20'],
            'ktp_address' => ['required', 'string'],
            'rt_rw' => ['required', 'string', 'max:20'],
            'kelurahan_desa' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'occupation' => ['required', 'string', 'max:100'],
        ]);

        Auth::user()->update($validated);

        return redirect()
            ->route('customer.order')
            ->with('success', __('Data profil KTP berhasil disimpan.'));
    }

    public function order()
    {
        $user = Auth::user();

        // Pastikan data KTP sudah ada sebelum order
        if (empty($user->nik) || empty($user->ktp_name)) {
            return redirect()
                ->route('customer.ktp')
                ->with('info', __('Silakan lengkapi data identitas KTP Anda terlebih dahulu sebelum melakukan pemesanan.'));
        }

<<<<<<< HEAD
<<<<<<< HEAD
        $currencies = $this->attachStockToCurrencies(Upload::all());
=======
        $currencies = Upload::all();
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
        $currencies = Upload::all();
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6

        return view('customer.order', compact('user', 'currencies'));
    }

<<<<<<< HEAD
<<<<<<< HEAD
    /**
     * Memetakan data stok fisik terkini ke daftar valas Upload.
     */
    private function attachStockToCurrencies($currencies)
    {
        $stocks = \App\Models\Stock::with('currency')->get()->keyBy(function ($s) {
            return strtoupper(trim($s->currency->code ?? ''));
        });

        $map = [
            'AMERIKA_100' => 'USD',
            'AMERIKA_100 - 50' => 'USDC',
            'AMERIKA_20 - 5' => 'USDK',
            'EURO_500 - 50' => 'EURO',
            'INGGRIS_50 - 20' => 'GBP',
            'SWISS_100 - 50' => 'CHF',
            'AUSTRALIA_100 - 50' => 'AUD',
            'KOREA SELATAN_50000' => 'KRW',
            'JEPANG_10000' => 'JPY',
            'THAILAND_1000 - 500' => 'THB',
            'SINGAPURA_100 - 50' => 'SGD',
            'MALAYSIA_100 - 50' => 'MYR',
            'CHINA_100' => 'CNY',
            'HONGKONG_1000 - 500' => 'HKD',
            'BRUNEI_100 - 50' => 'BND',
            'TAIWAN_1000 - 500' => 'TWD',
            'FILIPINA_1000 - 500' => 'PHP',
            'TURKI_100 - 5' => 'TURKI',
            'VIETNAM_500.000' => 'VND',
            'UNI EMIRAT_1000 - 50' => 'AED',
            'ARAB SAUDI_500' => 'SAR500',
            'ARAB SAUDI_100' => 'SAR100',
            'ARAB SAUDI_50' => 'SAR50',
            'ARAB SAUDI_20 - 10' => 'SAR10',
            'ARAB SAUDI_5' => 'SAR5',
        ];

        foreach ($currencies as $c) {
            $mu = strtoupper(trim((string) $c->MATA_UANG));
            $pec = trim((string) $c->PECAHAN);
            $key = $mu . '_' . $pec;

            $code = $map[$key] ?? $mu;
            $stock = $stocks->get($code) ?? $stocks->get($mu);

            $c->stock_amount = $stock ? (int) $stock->amount : 0;
            $c->currency_code = $code;
        }

        return $currencies;
    }

=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
    public function cart()
    {
        $cart = session()->get('cart', []);

        return view('customer.cart', compact('cart'));
    }

    public function addToCart(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.transaction_type' => ['required', 'in:buy,sell'],
<<<<<<< HEAD
<<<<<<< HEAD
            'items.*.currency' => ['required', 'string', 'max:50'],
            'items.*.pecahan' => ['nullable', 'string', 'max:50'],
=======
            'items.*.currency' => ['required', 'string', 'max:20'],
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
            'items.*.currency' => ['required', 'string', 'max:20'],
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
            'items.*.amount' => ['required', 'numeric', 'min:1'],
        ]);

        $cart = session()->get('cart', []);

        foreach ($validated['items'] as $newItem) {
            $found = false;

            foreach ($cart as &$cartItem) {
                if (
                    $cartItem['transaction_type'] === $newItem['transaction_type']
                    && $cartItem['currency'] === $newItem['currency']
<<<<<<< HEAD
<<<<<<< HEAD
                    && ($cartItem['pecahan'] ?? null) === ($newItem['pecahan'] ?? null)
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
                ) {
                    $cartItem['amount'] += $newItem['amount'];
                    $found = true;
                    break;
                }
            }

            unset($cartItem);

            if (! $found) {
                $cart[] = [
                    'transaction_type' => $newItem['transaction_type'],
                    'currency' => $newItem['currency'],
<<<<<<< HEAD
<<<<<<< HEAD
                    'pecahan' => $newItem['pecahan'] ?? null,
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
                    'amount' => $newItem['amount'],
                ];
            }
        }

        session()->put('cart', $cart);

        return redirect()
            ->route('customer.cart')
            ->with('success', __('Valuta berhasil ditambahkan ke keranjang.'));
    }

    public function updateCart(Request $request, int $index)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
        ]);

        $cart = session()->get('cart', []);

        if (! isset($cart[$index])) {
            return redirect()
                ->route('customer.cart')
                ->with('error', __('Item keranjang tidak ditemukan.'));
        }

        $cart[$index]['amount'] = $validated['amount'];

        session()->put('cart', $cart);

        return redirect()
            ->route('customer.cart')
            ->with('success', __('Jumlah valuta berhasil diperbarui.'));
    }

    public function removeFromCart(int $index)
    {
        $cart = session()->get('cart', []);

        if (! isset($cart[$index])) {
            return redirect()
                ->route('customer.cart')
                ->with('error', __('Item keranjang tidak ditemukan.'));
        }

        unset($cart[$index]);

        session()->put('cart', array_values($cart));

        return redirect()
            ->route('customer.cart')
            ->with('success', __('Item berhasil dihapus dari keranjang.'));
    }

    public function saveOrder(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.transaction_type' => ['required', 'in:buy,sell'],
<<<<<<< HEAD
<<<<<<< HEAD
            'items.*.currency' => ['required', 'string', 'max:50'],
            'items.*.pecahan' => ['nullable', 'string', 'max:50'],
=======
            'items.*.currency' => ['required', 'string', 'max:20'],
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
            'items.*.currency' => ['required', 'string', 'max:20'],
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
            'items.*.amount' => ['required', 'numeric', 'min:1'],
        ]);

        session([
            'order_data' => [
                'pickup_location' => 'Kantor Tanjung Karang',
                'items' => $validated['items'],
            ],
        ]);

        return redirect()
            ->route('customer.order.confirmation');
    }

    public function confirmation()
    {
        $orderData = session('order_data');

        if (! $orderData || empty($orderData['items'])) {
            return redirect()
                ->route('customer.order')
                ->withErrors([
                    'order' => __('Data pesanan belum lengkap atau sudah kedaluwarsa.'),
                ]);
        }

        $user = Auth::user();
<<<<<<< HEAD
<<<<<<< HEAD
        $currencies = Upload::all();
        $orderSummary = $this->buildOrderSummary($orderData['items'], $currencies);

        return view('customer.confirmation', compact(
            'orderData',
            'user',
            'currencies',
            'orderSummary'
        ));
    }

    private function buildOrderSummary(array $items, $rates): array
    {
        $rows = [];
        $totalBuy = 0.0;
        $totalSell = 0.0;
        $hasBuy = false;
        $hasSell = false;
        $hasMissingRate = false;

        foreach ($items as $key =>$item) {
            $isBuy = ($item['transaction_type'] ?? null) === 'buy';
            $pecahan = $item['pecahan'] ?? null;

            $rateRow = blank($pecahan)
                ? null
                : $rates->first(function ($rate) use ($item, $pecahan) {
                    return trim((string) $rate->MATA_UANG) === trim((string) $item['currency'])
                        && trim((string) $rate->PECAHAN) === trim((string) $pecahan);
                });

            $rate = $rateRow ? (float) ($isBuy ? $rateRow->JUAL : $rateRow->BELI) : null;

            if ($rate !== null && $rate <= 0) {
                $rate = null;
            }

            $total = $rate !== null ? round((float) $item['amount'] * $rate, 2) : null;

            if ($isBuy) {
                $hasBuy = true;
            } else {
                $hasSell = true;
            }

            if ($total === null) {
                $hasMissingRate = true;
            } elseif ($isBuy) {
                $totalBuy += $total;
            } else {
                $totalSell += $total;
            }

            $rows[$key] = ['pecahan' => $pecahan, 'rate' => $rate, 'total' => $total];
        }

        return [
            'items' => $rows,
            'total_buy' => round($totalBuy, 2),
            'total_sell' => round($totalSell, 2),
            'has_buy' => $hasBuy,
            'has_sell' => $hasSell,
            'has_missing_rate' => $hasMissingRate,
        ];
    }

=======
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6

        return view('customer.confirmation', compact(
            'orderData',
            'user'
        ));
    }

<<<<<<< HEAD
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
    public function confirmOrder(WhatsAppService $whatsappService)
    {
        $orderData = session('order_data');

        if (! $orderData || empty($orderData['items'])) {
            return redirect()
                ->route('customer.order')
                ->withErrors([
                    'order' => __('Data pesanan belum lengkap atau sudah kedaluwarsa.'),
                ]);
        }

        $firstItem = $orderData['items'][0];
        $isSingle = count($orderData['items']) === 1;

        $order = Order::create([
            'user_id' => Auth::id(),
            'pickup_location' => 'Kantor Tanjung Karang',
            'transaction_type' => $isSingle ? $firstItem['transaction_type'] : 'multi',
            'currency' => $isSingle ? $firstItem['currency'] : 'MULTI',
            'amount' => $isSingle ? $firstItem['amount'] : collect($orderData['items'])->sum('amount'),
<<<<<<< HEAD
<<<<<<< HEAD
            'status' => 'pending',
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
        ]);

        foreach ($orderData['items'] as $item) {
            $order->items()->create([
                'transaction_type' => $item['transaction_type'],
                'currency' => $item['currency'],
<<<<<<< HEAD
<<<<<<< HEAD
                'pecahan' => $item['pecahan'] ?? null,
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
                'amount' => $item['amount'],
            ]);
        }

        $order->load(['user', 'items']);

<<<<<<< HEAD
<<<<<<< HEAD
        $orderSummary = $this->buildOrderSummary($orderData['items'], Upload::all());

        $whatsappService->sendOrderNotification($order, $orderData['items'], $orderSummary);
=======
        $whatsappService->sendOrderNotification($order);
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
        $whatsappService->sendOrderNotification($order);
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6

        session()->forget('order_data');

        return redirect()
            ->route('customer.order.success');
    }

    public function success()
    {
        return view('customer.success');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('customer.cart')
                ->with('error', __('Keranjang pesanan masih kosong.'));
        }

        session([
            'order_data' => [
                'pickup_location' => 'Kantor Tanjung Karang',
                'items' => $cart,
            ],
        ]);

        return redirect()
            ->route('customer.order.confirmation');
    }
}
