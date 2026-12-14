<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between no-print">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                @php $firstTrx = $transactions->first(); @endphp
                {{ __('Kwitansi Transaksi #' . ($firstTrx->receipt_no ?: $firstTrx->id)) }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm font-bold text-gray-700 bg-gray-200 rounded hover:bg-gray-300">
                    Kembali ke Dashboard
                </a>
                <button onclick="window.print()" class="px-4 py-2 text-sm font-bold text-white bg-blue-600 rounded hover:bg-blue-700">
                    🖨️ Cetak Struk
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-12 no-print">
        <div class="mx-auto max-w-md sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($firstTrx->payment_status == 'pending')
                    <div class="text-center mb-4 text-yellow-700 bg-yellow-50 p-4 rounded font-semibold text-sm shadow-sm border border-yellow-200">
                        <p class="mb-2 text-lg">⚠️ Menunggu Verifikasi Transfer</p>
                        <p class="font-normal text-gray-700">Instruksikan pelanggan transfer ke Rekening BCA:<br>
                           <span class="font-bold text-xl">{{ env('BCA_ACCOUNT_NUMBER', '0237778999') }}</span><br>
                           a.n <span class="uppercase">{{ env('BCA_ACCOUNT_NAME', 'PT BINA SUKSES VALASINDO') }}</span>
                        </p>
                        <form action="{{ route('transactions.verify', $firstTrx->receipt_no ?: $firstTrx->id) }}" method="POST" class="mt-4">
                            @csrf
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 shadow-sm transition" onclick="return confirm('PENTING: Pastikan Anda sudah mengecek mutasi masuk di m-BCA/KlikBCA. Lanjutkan Verifikasi Lunas?')">
                                ✔️ Verifikasi Pembayaran (Tandai Lunas)
                            </button>
                        </form>
                    </div>
                    @else
                    <div class="text-center mb-4 text-green-700 bg-green-50 p-2 rounded font-semibold text-sm">
                        🎉 Transaksi Lunas / Berhasil Disimpan!
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Container Struk Utama -->
    <div class="flex justify-center pb-12 print:pb-0 print:pt-0">
        <div class="w-full max-w-sm p-6 bg-white border border-gray-200 rounded shadow-md font-mono text-sm print:border-0 print:shadow-none print:p-0" id="receipt">
            <!-- Header -->
            <div class="text-center border-b border-dashed border-gray-300 pb-4 mb-4">
                <h1 class="font-bold text-base uppercase">KUPVA BB</h1>
                <h2 class="font-bold text-lg uppercase tracking-wide">PT. BINA SUKSES VALASINDO</h2>
                <p class="text-xs text-gray-500 mt-1">Jl. Raya Keuangan No. 88, Jakarta</p>
                <p class="text-xs text-gray-500">Izin No: 24/KUPVA-BB/2026</p>
                <p class="text-xs text-gray-500">Telp: (021) 555-1234</p>
            </div>

            <!-- Detail Transaksi -->
            <div class="space-y-2 border-b border-dashed border-gray-300 pb-4 mb-4 text-xs">
                <div class="flex justify-between">
                    <span>No. Ref:</span>
                    <span class="font-bold">#{{ $firstTrx->receipt_no ?: 'TRX-' . str_pad($firstTrx->id, 6, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Tanggal:</span>
                    <span>{{ $firstTrx->created_at->format('d/m/Y H:i') }} WIB</span>
                </div>
                <div class="flex justify-between">
                    <span>Kasir:</span>
                    <span class="uppercase">{{ $firstTrx->user->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Jenis:</span>
                    <span class="font-bold px-2 py-0.5 rounded text-white text-[10px] uppercase {{ $firstTrx->type == 'buy' ? 'bg-green-600' : 'bg-indigo-600' }}">
                        {{ $firstTrx->type == 'buy' ? 'PEMBELIAN (BUY)' : 'PENJUALAN (SELL)' }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span>Metode:</span>
                    <span class="uppercase font-bold">
                        {{ $firstTrx->payment_method ?? 'CASH' }}
                        @if($firstTrx->payment_method == 'transfer')
                            - {{ $firstTrx->payment_status == 'success' ? 'LUNAS' : 'PENDING' }}
                        @endif
                    </span>
                </div>
            </div>

            <!-- Rincian Valas -->
            <div class="space-y-3 border-b border-dashed border-gray-300 pb-4 mb-4">
                <div class="flex justify-between font-bold text-xs uppercase text-gray-500">
                    <span>Mata Uang</span>
                    <span>Subtotal</span>
                </div>
                @php $grandTotal = 0; @endphp
                @foreach($transactions as $trx)
                    @php $grandTotal += $trx->total_idr; @endphp
                    <div>
                        <div class="flex justify-between font-bold text-sm">
                            <span>{{ $trx->currency->code }} ({{ number_format($trx->amount, 0, ',', '.') }} jumlah valas)</span>
                            <span>Rp {{ number_format($trx->total_idr, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-xs text-gray-500">
                            <span>Kurs: Rp {{ number_format($trx->rate, 2, ',', '.') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Total IDR -->
            <div class="flex justify-between items-center py-2 mb-6 bg-gray-50 p-2 rounded print:bg-transparent print:p-0">
                <span class="font-bold text-xs">TOTAL RUPIAH:</span>
                <span class="font-bold text-base">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
            </div>

            <!-- Tanda Tangan -->
            <div class="grid grid-cols-2 gap-4 text-center text-xs mt-8 mb-6 pt-4 border-t border-gray-100">
                <div>
                    <p class="mb-12">Kasir</p>
                    <div class="border-b border-gray-300 mx-4"></div>
                    <p class="mt-1 uppercase text-[10px] text-gray-500">{{ $firstTrx->user->name }}</p>
                </div>
                <div>
                    <p class="mb-12">Nasabah</p>
                    <div class="border-b border-gray-300 mx-4"></div>
                    <p class="mt-1 text-[10px] text-gray-500">Tanda Tangan</p>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center text-[10px] text-gray-400 leading-tight">
                <p class="font-bold text-gray-600">PENTING / IMPORTANT</p>
                <p class="mt-1">Uang yang sudah ditukar tidak dapat dikembalikan atau dibatalkan.</p>
                <p>Harap hitung kembali uang Anda sebelum meninggalkan kasir.</p>
                <p class="mt-2 text-gray-300">~ Terima Kasih ~</p>
            </div>
        </div>
    </div>

    <!-- Style Print Khusus -->
    <style>
        @media print {
            /* Sembunyikan elemen navigasi, header, dan footer bawaan web */
            body * {
                visibility: hidden;
                background: white !important;
            }
            /* Tampilkan hanya kontainer struk */
            #receipt, #receipt * {
                visibility: visible;
            }
            #receipt {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                max-width: 80mm; /* Sesuai printer thermal standar */
                margin: 0;
                padding: 10px;
                border: none;
                box-shadow: none;
            }
            /* Matikan margin page */
            @page {
                size: auto;
                margin: 0mm;
            }
            /* Hilangkan elemen non-print */
            .no-print {
                display: none !important;
            }
        }
    </style>
</x-app-layout>
