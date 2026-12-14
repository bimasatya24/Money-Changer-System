<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Riwayat Transaksi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            <!-- Flash Alert Success / Error -->
            @if (session('success'))
                <div class="p-4 mb-6 text-green-700 bg-green-100 rounded-lg font-semibold shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 mb-6 text-red-700 bg-red-100 rounded-lg shadow-sm">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Panel Filter & Pencarian -->
            <div class="p-6 mb-6 bg-white rounded-lg shadow-sm">
                <form action="{{ route('transactions.history') }}" method="GET">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-5">
                        <!-- Jenis Transaksi -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase">Jenis</label>
                            <select name="type" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="">Semua Jenis</option>
                                <option value="buy" {{ request('type') == 'buy' ? 'selected' : '' }}>BUY</option>
                                <option value="sell" {{ request('type') == 'sell' ? 'selected' : '' }}>SELL</option>
                            </select>
                        </div>

                        <!-- Metode Pembayaran -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase">Metode</label>
                            <select name="payment_method" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="">Semua</option>
                                <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>CASH</option>
                                <option value="transfer" {{ request('payment_method') == 'transfer' ? 'selected' : '' }}>TRANSFER</option>
                            </select>
                        </div>

                        <!-- Mata Uang -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase">Mata Uang</label>
                            <select name="currency_id" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="">Semua Valas</option>
                                @foreach($currencies as $currency)
                                    <option value="{{ $currency->id }}" {{ request('currency_id') == $currency->id ? 'selected' : '' }}>{{ $currency->code }} - {{ $currency->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Rentang Tanggal Mulai -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase">Tanggal Mulai</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>

                        <!-- Rentang Tanggal Selesai -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase">Tanggal Selesai</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>

                        <!-- Cari Kasir / No. Ref -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase">Cari</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Kasir / ID..." class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>
                    </div>

                    <div class="flex justify-end mt-4 space-x-2">
                        <a href="{{ route('transactions.history') }}" class="px-4 py-2 text-sm font-semibold text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200 transition">
                            Reset Filter
                        </a>
                        <button type="submit" class="px-4 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-md hover:bg-indigo-700 transition">
                            Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tabel Riwayat Transaksi -->
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="w-full divide-y divide-gray-200 border">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase border tracking-wider">No. Ref</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase border tracking-wider">Tanggal & Waktu</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase border tracking-wider">Kasir</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase border tracking-wider">Jenis</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase border tracking-wider">Metode</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase border tracking-wider">Valas</th>
                                    <th class="px-4 py-3 text-right text-xs font-bold text-gray-500 uppercase border tracking-wider">Amount</th>
                                    <th class="px-4 py-3 text-right text-xs font-bold text-gray-500 uppercase border tracking-wider">Kurs</th>
                                    <th class="px-4 py-3 text-right text-xs font-bold text-gray-500 uppercase border tracking-wider">Total Rupiah</th>
                                    @can('is-admin')
                                        <th class="px-4 py-3 text-right text-xs font-bold text-gray-500 uppercase border tracking-wider">Profit (IDR)</th>
                                    @endcan
                                    <th class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase border tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($transactions as $trx)
                                    <tr class="hover:bg-gray-50 transition">
                                        <!-- No. Ref -->
                                        <td class="px-4 py-3 text-sm font-semibold border text-indigo-600 hover:underline">
                                            <a href="{{ route('transactions.show', $trx->group_id) }}">
                                                @if($trx->receipt_no)
                                                    #{{ $trx->receipt_no }}
                                                @else
                                                    #TRX-{{ str_pad($trx->id, 6, '0', STR_PAD_LEFT) }}
                                                @endif
                                            </a>
                                        </td>
                                        <!-- Tanggal & Waktu -->
                                        <td class="px-4 py-3 text-sm text-gray-500 border">
                                            {{ $trx->created_at->format('d/m/Y H:i') }} WIB
                                        </td>
                                        <!-- Kasir -->
                                        <td class="px-4 py-3 text-sm text-gray-700 border">
                                            {{ $trx->user->name }}
                                        </td>
                                        <!-- Jenis -->
                                        <td class="px-4 py-3 text-sm text-center border">
                                            @if ($trx->is_adjustment)
                                                <span class="px-2 py-1 text-xs font-bold rounded-full bg-yellow-100 text-yellow-800">
                                                    KOREKSI
                                                </span>
                                            @elseif ($trx->type == 'buy')
                                                <span class="px-2 py-1 text-xs font-bold rounded-full bg-green-100 text-green-800">
                                                    BUY
                                                </span>
                                            @else
                                                <span class="px-2 py-1 text-xs font-bold rounded-full bg-indigo-100 text-indigo-800">
                                                    SELL
                                                </span>
                                            @endif
                                        </td>
                                        <!-- Metode -->
                                        <td class="px-4 py-3 text-sm text-center border">
                                            @if ($trx->is_adjustment)
                                                <span class="px-2 py-1 text-xs font-bold rounded-full bg-gray-100 text-gray-800">
                                                    -
                                                </span>
                                            @else
                                                <div class="flex flex-col items-center gap-1">
                                                    <span class="px-2 py-1 text-xs font-bold rounded-full {{ $trx->payment_method == 'cash' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                                        {{ strtoupper($trx->payment_method) }}
                                                    </span>
                                                    @if($trx->payment_method == 'transfer')
                                                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-full {{ $trx->payment_status == 'success' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800 border border-yellow-300' }}">
                                                            {{ strtoupper($trx->payment_status) }}
                                                        </span>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                        <!-- Valas -->
                                        <td class="px-4 py-3 text-sm text-center font-semibold border text-gray-800">
                                            @if($trx->items_count > 1)
                                                <span class="text-xs px-2 py-1 bg-purple-100 text-purple-800 rounded-full">MULTI-VALAS ({{ $trx->items_count }})</span>
                                            @else
                                                {{ $trx->currency->code ?? '-' }}
                                            @endif
                                        </td>
                                        <!-- Amount -->
                                        <td class="px-4 py-3 text-sm text-right font-mono border">
                                            @if($trx->items_count > 1)
                                                -
                                            @else
                                                {{ number_format($trx->amount, 0, ',', '.') }}
                                            @endif
                                        </td>
                                        <!-- Kurs -->
                                        <td class="px-4 py-3 text-sm text-right font-mono border">
                                            @if($trx->items_count > 1)
                                                -
                                            @elseif($trx->is_adjustment)
                                                -
                                            @else
                                                {{ number_format($trx->rate, 2, ',', '.') }}
                                            @endif
                                        </td>
                                        <!-- Total Rupiah -->
                                        <td class="px-4 py-3 text-sm text-right font-bold font-mono border">
                                            Rp {{ number_format($trx->total_idr, 0, ',', '.') }}
                                        </td>
                                        <!-- Profit (Admin Only) -->
                                        @can('is-admin')
                                            <td class="px-4 py-3 text-sm text-right font-mono border {{ $trx->profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                                @if ($trx->is_adjustment)
                                                    -
                                                @elseif ($trx->type == 'buy')
                                                    Rp 0
                                                @else
                                                    Rp {{ number_format($trx->profit, 0, ',', '.') }}
                                                @endif
                                            </td>
                                        @endcan
                                        <!-- Aksi -->
                                        <td class="px-4 py-3 text-sm text-center border">
                                            <div class="flex justify-center space-x-2">
                                                <a href="{{ route('transactions.show', $trx->group_id) }}" class="text-indigo-600 hover:text-indigo-900" title="Lihat Detail / Cetak">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                </a>
                                                
                                                @can('is-admin')
                                                    @if($trx->items_count == 1)
                                                    <a href="{{ route('transactions.edit', $trx->id) }}" class="text-blue-600 hover:text-blue-900" title="Edit Transaksi">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                    </a>
                                                    
                                                    <form action="{{ route('transactions.destroy', $trx->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini? Penghapusan akan mengembalikan stok seperti semula (batal).');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus Transaksi (Batal)">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                        </button>
                                                    </form>
                                                    @endif
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ Auth::user()->role === 'admin' ? 11 : 10 }}" class="px-4 py-6 text-center text-gray-500">
                                            Tidak ditemukan data transaksi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination Links -->
                    <div class="mt-4">
                        {{ $transactions->links() }}
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
