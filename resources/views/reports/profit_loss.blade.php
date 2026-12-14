<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4 no-print">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Laporan Laba Rugi Valas') }}
            </h2>
            <button onclick="window.print()" class="px-4 py-2 text-sm font-bold text-white bg-blue-600 rounded shadow hover:bg-blue-700 transition">
                🖨️ Cetak Laporan Laba Rugi
            </button>
        </div>
    </x-slot>

    <!-- Header Cetakan (Hanya muncul saat print) -->
    <div class="hidden print:block text-center pb-6 border-b border-gray-300 mb-6 font-sans">
        <h1 class="font-bold text-2xl uppercase tracking-wider text-gray-900">PT. Bina Sukses Valasindo</h1>
        <h2 class="font-bold text-lg uppercase tracking-wide text-gray-600 mt-1">Laporan Laba Rugi Valas</h2>
        <p class="text-sm font-medium text-gray-500 mt-1">
            Periode: {{ \Carbon\Carbon::parse($startDateInput)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDateInput)->format('d/m/Y') }}
        </p>
        <p class="text-xs text-gray-500 mt-1">Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB</p>
    </div>

    <div class="py-12 print:py-0">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            <!-- Filter Tanggal -->
            <div class="p-6 mb-6 bg-white rounded-lg shadow-sm border border-gray-100 no-print">
                <form action="{{ route('reports.profit_loss') }}" method="GET" class="flex flex-wrap items-end gap-4">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                        <input type="date" name="start_date" id="start_date" value="{{ $startDateInput }}" class="block mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    </div>
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700">Tanggal Akhir</label>
                        <input type="date" name="end_date" id="end_date" value="{{ $endDateInput }}" class="block mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    </div>
                    <div>
                        <button type="submit" class="px-4 py-2 text-sm font-bold text-white bg-blue-600 rounded hover:bg-blue-700 transition">
                            🔍 Filter Laporan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Kartu Metrik Utama -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6 print-metrics">
                <div class="p-6 bg-green-50 text-green-800 rounded-lg shadow-sm border border-green-200 metric-card">
                    <h3 class="text-xs font-bold uppercase tracking-wider opacity-80">Nilai Pembelian (Buy)</h3>
                    <p class="text-2xl font-bold mt-1">Rp {{ number_format($totalBuy, 0, ',', '.') }}</p>
                </div>
                <div class="p-6 bg-blue-50 text-blue-800 rounded-lg shadow-sm border border-blue-200 metric-card">
                    <h3 class="text-xs font-bold uppercase tracking-wider opacity-80">Nilai Penjualan (Sell)</h3>
                    <p class="text-2xl font-bold mt-1">Rp {{ number_format($totalSell, 0, ',', '.') }}</p>
                </div>
                <div class="p-6 bg-indigo-50 text-indigo-900 rounded-lg shadow-sm border border-indigo-200 metric-card">
                    <h3 class="text-xs font-bold uppercase tracking-wider opacity-80">Total Keuntungan Bersih (Laba)</h3>
                    <p class="text-3xl font-extrabold mt-1 text-indigo-700">Rp {{ number_format($totalProfit, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Rekapitulasi per Mata Uang -->
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg mb-6 print:shadow-none print:border-0">
                <div class="p-6 border-b border-gray-200 print:p-0 print:border-0">
                    <h3 class="font-bold text-lg text-gray-800 mb-4 print:mb-2">Rekapitulasi per Valas</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full border divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase border">Valas</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase border">Jumlah Beli</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase border">Total Beli (IDR)</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase border">Jumlah Jual</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase border">Total Jual (IDR)</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase border">Laba Bersih (IDR)</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($currencyReports as $rep)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 text-sm font-bold border">{{ $rep->currency->code }}</td>
                                        <td class="px-4 py-3 text-sm text-right border">{{ number_format($rep->total_buy_amount, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 text-sm text-right text-gray-600 border">Rp {{ number_format($rep->total_buy_idr, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 text-sm text-right border">{{ number_format($rep->total_sell_amount, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 text-sm text-right text-gray-600 border">Rp {{ number_format($rep->total_sell_idr, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 text-sm text-right font-bold text-green-700 border">Rp {{ number_format($rep->total_profit, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-4 text-center text-sm text-gray-500">Tidak ada rekapitulasi valas pada periode ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Detail Histori Transaksi -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg print:shadow-none print:border-0">
                <div class="p-6 print:p-0">
                    <h3 class="font-bold text-lg text-gray-800 mb-4 print:mb-2">Rincian Riwayat Transaksi</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full border divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase border">Waktu</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase border">Kasir</th>
                                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase border">Tipe</th>
                                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase border">Valas</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase border">Jumlah</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase border">Rate / Kurs</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase border">Total (IDR)</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase border">Laba (IDR)</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($transactions as $trx)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2 text-xs text-gray-500 border">{{ $trx->created_at->format('d/m H:i') }} WIB</td>
                                        <td class="px-4 py-2 text-sm border uppercase">{{ $trx->user->name }}</td>
                                        <td class="px-4 py-2 text-sm text-center font-bold border {{ $trx->type == 'buy' ? 'text-green-600' : 'text-indigo-600' }}">
                                            {{ strtoupper($trx->type) }}
                                        </td>
                                        <td class="px-4 py-2 text-sm text-center font-bold border">{{ $trx->currency->code }}</td>
                                        <td class="px-4 py-2 text-sm text-right border">{{ number_format($trx->amount, 0, ',', '.') }}</td>
                                        <td class="px-4 py-2 text-sm text-right border">Rp {{ number_format($trx->rate, 0, ',', '.') }}</td>
                                        <td class="px-4 py-2 text-sm text-right font-semibold border">Rp {{ number_format($trx->total_idr, 0, ',', '.') }}</td>
                                        <td class="px-4 py-2 text-sm text-right font-bold text-green-700 border">
                                            {{ $trx->type == 'sell' ? 'Rp ' . number_format($trx->profit, 0, ',', '.') : '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-4 py-4 text-center text-sm text-gray-500">Tidak ada transaksi dalam rentang tanggal ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Style Print Laporan Laba Rugi -->
    <style>
        @media print {
            body * {
                visibility: hidden;
                background: white !important;
            }
            .print\:block, .print\:block * {
                visibility: visible;
            }
            .print\:block {
                display: block !important;
            }
            .py-12 {
                padding-top: 0 !important;
                padding-bottom: 0 !important;
            }
            .mx-auto {
                max-width: 100% !important;
                width: 100% !important;
            }
            table {
                width: 100% !important;
                border-collapse: collapse !important;
            }
            th, td {
                padding: 8px 12px !important;
                border: 1px solid #d1d5db !important;
                visibility: visible !important;
            }
            tbody *, tfoot *, thead * {
                visibility: visible !important;
            }
            /* Layout for metrics card in print */
            .print-metrics {
                display: grid !important;
                grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
                gap: 1.5rem !important;
                margin-bottom: 1.5rem !important;
            }
            .metric-card {
                border: 1px solid #d1d5db !important;
                background-color: #f9fafb !important;
                padding: 1rem !important;
                border-radius: 0.375rem !important;
            }
            .metric-card *, .metric-card * * {
                visibility: visible !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</x-app-layout>
