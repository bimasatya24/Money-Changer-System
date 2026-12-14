<?php

namespace Database\Seeders;

use App\Models\Currency;
use App\Models\Stock;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();
        $kasir = User::where('role', 'kasir')->first() ?? $admin;

        $adminId = $admin ? $admin->id : 1;
        $kasirId = $kasir ? $kasir->id : $adminId;

        // Daftar 35 mata uang sesuai kebutuhan bisnis (Tanpa koin & nominal bulat)
        $baseRates = [
            'USD' => 16000,
            'USDC' => 16000,
            'USDK' => 16000,
            'USDst' => 16000,
            'EURO' => 17000,
            'GBP' => 20500,
            'CHF' => 18000,
            'AUD' => 10500,
            'KRW' => 11,
            'JPY' => 100,
            'THB' => 430,
            'THBk' => 430,
            'SGD' => 11800,
            'SGDk' => 11800,
            'MYR' => 3400,
            'MYRk' => 3400,
            'CNY' => 2200,
            'CNYk' => 2200,
            'HKD' => 2050,
            'HKDk' => 2050,
            'BND' => 11800,
            'BNDk' => 11800,
            'TWD' => 490,
            'TWDk' => 490,
            'PHP' => 270,
            'PHPk' => 270,
            'TURKI' => 490,
            'VND' => 1,
            'AED' => 4350,
            'AEDk' => 4350,
            'SAR500' => 4250,
            'SAR100' => 4250,
            'SAR50' => 4250,
            'SAR10' => 4250,
            'SAR5' => 4250,
            'SAR1' => 4250,
        ];

        foreach ($baseRates as $code => $baseRate) {
            // 1. Simpan data mata uang
            $currency = Currency::firstOrCreate(
                ['code' => $code],
                ['name' => 'Pecahan ' . $code]
            );

            // Periksa jika sudah ada stok untuk currency ini
            if (Stock::where('currency_id', $currency->id)->exists()) {
                continue;
            }

            // 2. Tentukan nominal transaksi berdasarkan nilai tukar
            $isLowValue = $baseRate < 200;
            $amount1 = $isLowValue ? 100000 : 5000;
            $amount2 = $isLowValue ? 60000 : 3000;
            $amount3 = $isLowValue ? 80000 : 4000;

            $sellIncrement = $isLowValue ? 5 : 200;
            $buy2Increment = $isLowValue ? 2 : 100;

            $rate1 = $baseRate;
            $rateSell = $baseRate + $sellIncrement;
            $rate3 = $baseRate + $buy2Increment;

            // 3. Buat Transaksi Beli Ke-1 (5 hari yang lalu)
            $remaining1 = $amount1 - $amount2;
            Transaction::create([
                'receipt_no' => 'TRX-' . now()->subDays(5)->format('Ymd') . '-B-' . str_pad($currency->id, 3, '0', STR_PAD_LEFT),
                'user_id' => $adminId,
                'currency_id' => $currency->id,
                'type' => 'buy',
                'amount' => $amount1,
                'amount_remaining' => $remaining1,
                'rate' => $rate1,
                'total_idr' => $amount1 * $rate1,
                'profit' => 0,
                'payment_method' => 'cash',
                'payment_status' => 'success',
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ]);

            // 4. Buat Transaksi Jual (4 hari yang lalu)
            $profit = ($rateSell - $rate1) * $amount2;
            Transaction::create([
                'receipt_no' => 'TRX-' . now()->subDays(4)->format('Ymd') . '-S-' . str_pad($currency->id, 3, '0', STR_PAD_LEFT),
                'user_id' => $kasirId,
                'currency_id' => $currency->id,
                'type' => 'sell',
                'amount' => $amount2,
                'amount_remaining' => 0,
                'rate' => $rateSell,
                'total_idr' => $amount2 * $rateSell,
                'profit' => $profit,
                'payment_method' => 'cash',
                'payment_status' => 'success',
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(4),
            ]);

            // 5. Buat Transaksi Beli Ke-2 (2 hari yang lalu)
            Transaction::create([
                'receipt_no' => 'TRX-' . now()->subDays(2)->format('Ymd') . '-B2-' . str_pad($currency->id, 3, '0', STR_PAD_LEFT),
                'user_id' => $adminId,
                'currency_id' => $currency->id,
                'type' => 'buy',
                'amount' => $amount3,
                'amount_remaining' => $amount3,
                'rate' => $rate3,
                'total_idr' => $amount3 * $rate3,
                'profit' => 0,
                'payment_method' => 'cash',
                'payment_status' => 'success',
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ]);

            // 6. Hitung sisa stok fisik & modal rata-rata akhir
            $finalAmount = $remaining1 + $amount3;
            $totalCost = ($remaining1 * $rate1) + ($amount3 * $rate3);
            $avgCost = $finalAmount > 0 ? ($totalCost / $finalAmount) : 0;

            Stock::create([
                'currency_id' => $currency->id,
                'amount' => $finalAmount,
                'avg_cost' => round($avgCost),
            ]);
        }
    }
}
