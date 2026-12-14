<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Utama') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 font-semibold text-lg border-b border-gray-200 flex justify-between items-center">
                    <span>👋 Selamat bertugas, {{ Auth::user()->name }}!</span>
                    <span class="text-sm font-normal text-gray-500 bg-gray-50 px-3 py-1 rounded-full border">📅 {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

                <div class="bg-blue-500 rounded-lg shadow-sm p-6 text-white">
                    <h3 class="text-sm font-bold uppercase tracking-wider opacity-80">Total Transaksi Hari Ini</h3>
                    <p class="text-3xl font-bold mt-2">{{ $totalTrxCount }} <span class="text-lg font-normal">Trx</span></p>
                </div>

                <div class="bg-green-600 rounded-lg shadow-sm p-6 text-white">
                    <h3 class="text-sm font-bold uppercase tracking-wider opacity-80">Volume Pembelian (Buy)</h3>
                    <p class="text-3xl font-bold mt-2">Rp {{ number_format($totalBuyIdr, 0, ',', '.') }}</p>
                </div>

                <div class="bg-indigo-600 rounded-lg shadow-sm p-6 text-white">
                    <h3 class="text-sm font-bold uppercase tracking-wider opacity-80">Volume Penjualan (Sell)</h3>
                    <p class="text-3xl font-bold mt-2">Rp {{ number_format($totalSellIdr, 0, ',', '.') }}</p>
                </div>

            </div>

            @can('is-admin')
            <div class="grid grid-cols-1 mb-6">
                <div class="bg-yellow-500 rounded-lg shadow-sm p-6 text-white">
                    <h3 class="text-sm font-bold uppercase tracking-wider opacity-90">Laba / Keuntungan Kotor Hari Ini (IDR)</h3>
                    <p class="text-4xl font-bold mt-2">Rp {{ number_format($totalProfit, 0, ',', '.') }}</p>
                    <p class="text-xs mt-2 opacity-80">*Dihitung otomatis dari selisih kurs jual dan modal rata-rata harian berjalan.</p>
                </div>
            </div>
            @endcan

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="font-bold text-lg mb-4">5 Transaksi Terakhir</h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 border">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase border">Tanggal & Waktu</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase border">Kasir</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase border">Jenis</th>
                                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase border">Valas</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase border">Nominal (IDR)</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($latestTransactions as $trx)
                                <tr>
                                    <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500 border">
                                        {{ $trx->created_at->format('d/m/Y H:i') }} WIB
                                    </td>
                                    <td class="px-4 py-2 whitespace-nowrap text-sm border">{{ $trx->user->name }}</td>
                                    <td class="px-4 py-2 whitespace-nowrap text-sm font-bold border">
                                        @if ($trx->is_adjustment)
                                            <span class="text-yellow-600 font-bold">KOREKSI</span>
                                        @else
                                            <span class="{{ $trx->type == 'buy' ? 'text-green-600' : 'text-indigo-600' }}">
                                                {{ strtoupper($trx->type) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 whitespace-nowrap text-sm text-center font-bold border">{{ $trx->currency->code }}</td>
                                    <td class="px-4 py-2 whitespace-nowrap text-sm text-right font-bold border">
                                        Rp {{ number_format($trx->total_idr, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-4 text-center text-gray-500">Belum ada transaksi hari ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
