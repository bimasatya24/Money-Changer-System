<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
<<<<<<< HEAD
<<<<<<< HEAD
use App\Models\Order;
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6

class WhatsAppService
{
    /**
     * Mengirim pesan teks melalui WhatsApp Cloud API.
     */
    public function sendTextMessage(string $to, string $message): bool
    {
        if (! config('services.whatsapp.enabled')) {
            Log::info('WhatsApp notification disabled.', [
                'to' => $to,
            ]);

            return false;
        }

        $phoneNumberId = config('services.whatsapp.phone_number_id');
        $accessToken = config('services.whatsapp.access_token');

        if (! $phoneNumberId || ! $accessToken) {
            Log::warning('WhatsApp API credentials are not configured.');

            return false;
        }

        try {
            $response = Http::withToken($accessToken)
                ->post(
                    "https://graph.facebook.com/v23.0/{$phoneNumberId}/messages",
                    [
                        'messaging_product' => 'whatsapp',
                        'recipient_type' => 'individual',
                        'to' => $to,
                        'type' => 'text',
                        'text' => [
                            'preview_url' => false,
                            'body' => $message,
                        ],
                    ]
                );

            if ($response->successful()) {
                Log::info('WhatsApp message sent successfully.', [
                    'to' => $to,
                ]);

                return true;
            }

            Log::error('WhatsApp message failed.', [
                'to' => $to,
                'status' => $response->status(),
                'response' => $response->json(),
            ]);

            return false;
        } catch (\Throwable $e) {
            Log::error('WhatsApp API exception.', [
                'to' => $to,
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }

<<<<<<< HEAD
<<<<<<< HEAD
    public function sendOrderNotification(Order $order, ?array $items = null, ?array $summary = null): bool
=======
    public function sendOrderNotification($order): bool
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
    public function sendOrderNotification($order): bool
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
    {
        $adminPhone = config('services.whatsapp.admin_phone');

        if (! $adminPhone) {
            Log::warning('WhatsApp admin phone number is not configured.');

            return false;
        }

        $message = "🔔 *Pesanan Baru Money Changer (Ambil di Lokasi)*\n\n";

        $message .= "📋 *Informasi Pesanan*\n";
        $message .= "Kode Pesanan: #{$order->id}\n";
        $message .= "🏢 *Lokasi Pengambilan*: Kantor Tanjung Karang (No. 1)\n\n";

        $message .= "💱 *Daftar Item Valuta:*\n";
<<<<<<< HEAD
<<<<<<< HEAD
        if (! empty($items) && $summary !== null) {
            $message .= $this->buildItemLines($items, $summary);
        } elseif ($order->items && $order->items->count() > 0) {
=======
        if ($order->items && $order->items->count() > 0) {
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
        if ($order->items && $order->items->count() > 0) {
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
            foreach ($order->items as $index => $item) {
                $type = $item->transaction_type === 'buy' ? 'Beli' : 'Jual';
                $amountFormatted = number_format($item->amount, 2, ',', '.');
                $num = $index + 1;
                $message .= "{$num}. [{$type}] {$amountFormatted} {$item->currency}\n";
            }
        } elseif ($order->currency && $order->amount) {
            $type = $order->transaction_type === 'buy' ? 'Beli' : 'Jual';
            $amountFormatted = number_format($order->amount, 2, ',', '.');
            $message .= "1. [{$type}] {$amountFormatted} {$order->currency}\n";
        }

        $message .= "\n👤 *Data Pelanggan:*\n";
        if ($order->user) {
            $message .= 'Nama: '.($order->user->ktp_name ?? '-')."\n";
            $message .= 'No. HP: '.($order->user->phone ?? '-')."\n";
            $message .= 'NIK: '.($order->user->nik ?? '-')."\n";
            $message .= 'Alamat KTP: '.($order->user->ktp_address ?? '-')."\n";
        }

        $message .= "\nMohon siapkan valuta di Kantor Tanjung Karang untuk diambil oleh pelanggan.";

        return $this->sendTextMessage($adminPhone, $message);
    }
<<<<<<< HEAD
<<<<<<< HEAD

    private function buildItemLines(array $items, array $summary): string
    {
        $lines = '';
        $num = 0;

        foreach ($items as $key => $item) {
            $num++;
            $line = $summary['items'][$key] ?? ['pecahan' => null, 'rate' => null, 'total' => null];
            $isBuy = ($item['transaction_type'] ?? null) === 'buy';
            $type = $isBuy ? 'Beli' : 'Jual';
            $pecahan = filled($line['pecahan']) ? $line['pecahan'] : '-';
            $amountFormatted = number_format((float) $item['amount'], 2, ',', '.');

            $lines .= "{$num}. [{$type}] {$item['currency']} (Pecahan: {$pecahan})\n";
            $lines .= "   Nominal: {$amountFormatted} {$item['currency']}\n";

            if ($line['rate'] !== null && $line['total'] !== null) {
                $rateLabel = $isBuy ? 'Kurs Jual' : 'Kurs Beli';
                $totalLabel = $isBuy ? 'Total Dibayar Pelanggan' : 'Total Diterima Pelanggan';
                $lines .= "   {$rateLabel}: Rp ".number_format($line['rate'], 2, ',', '.')."\n";
                $lines .= "   {$totalLabel}: Rp ".number_format($line['total'], 2, ',', '.')."\n";
            } else {
                $lines .= "   Kurs: tidak ditemukan untuk mata uang & pecahan ini\n";
                $lines .= "   Total: belum dapat dihitung\n";
            }
        }

        $lines .= "\n";

        if (! empty($summary['has_buy'])) {
            $lines .= "💰 *Total Rupiah yang Harus Dibayar Pelanggan:* Rp ".number_format($summary['total_buy'], 2, ',', '.')."\n";
        }

        if (! empty($summary['has_sell'])) {
            $lines .= "💵 *Total Rupiah yang Akan Diterima Pelanggan:* Rp ".number_format($summary['total_sell'], 2, ',', '.')."\n";
        }

        if (! empty($summary['has_missing_rate'])) {
            $lines .= "⚠️ Total belum mencakup item yang kursnya tidak ditemukan.\n";
        }

        return $lines;
    }
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
}
