<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currencies = \App\Models\Currency::all();
        $users = \App\Models\User::whereIn('role', ['admin', 'kasir'])->get();

        if ($currencies->isEmpty() || $users->isEmpty()) {
            return;
        }

        $startDate = \Carbon\Carbon::now()->subDays(14);
        $endDate = \Carbon\Carbon::now();
        $days = $startDate->diffInDays($endDate);

        $transactions = [];
        $paymentMethods = ['cash', 'transfer'];
        $types = ['buy', 'sell'];

        for ($i = 0; $i < 30; $i++) {
            $date = $startDate->copy()->addDays(rand(0, $days))->addHours(rand(8, 17))->addMinutes(rand(0, 59));
            $currency = $currencies->random();
            $type = $types[array_rand($types)];
            $amount = rand(50, 500);
            $stock = \App\Models\Stock::where('currency_id', $currency->id)->first();
            $baseRate = $stock && $stock->avg_cost > 0 ? (int)$stock->avg_cost : 15000;
            $rate = $type === 'buy' ? $baseRate : $baseRate + 200;
            $total_idr = $amount * $rate;
            $profit = $type === 'sell' ? $amount * 200 : 0;

            $transactions[] = [
                'receipt_no' => 'TRX-' . $date->format('Ymd-His') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'user_id' => $users->random()->id,
                'currency_id' => $currency->id,
                'type' => $type,
                'amount' => $amount,
                'amount_remaining' => $type === 'buy' ? $amount : 0,
                'is_adjustment' => false,
                'rate' => $rate,
                'total_idr' => $total_idr,
                'profit' => $profit,
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'payment_status' => 'success',
                'created_at' => $date,
                'updated_at' => $date,
            ];
        }

        \App\Models\Transaction::insert($transactions);
    }
}
