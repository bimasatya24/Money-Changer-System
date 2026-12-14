<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between no-print">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Laporan Mutasi Stok ' . $type . ' - ' . \Carbon\Carbon::parse($startDate)->format('d/m/Y') . ' s/d ' . \Carbon\Carbon::parse($endDate)->format('d/m/Y')) }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('stocks.index') }}" class="px-4 py-2 text-sm font-bold text-gray-700 bg-gray-200 rounded hover:bg-gray-300">
                    Kembali
                </a>
                <button onclick="window.print()" class="px-4 py-2 text-sm font-bold text-white bg-blue-600 rounded hover:bg-blue-700">
                    🖨️ Cetak Laporan
                </button>
            </div>
        </div>
    </x-slot>

    <!-- Area Cetak Laporan -->
    <div class="py-12 print:py-0 print:pt-0">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8 print:max-w-full print:px-0">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg print:shadow-none print:border-none" id="print-area">
                <div class="p-6 text-gray-900 print:p-0">
                    
                    <!-- Kop Surat Laporan -->
                    <div class="hidden print:block text-center mb-6 border-b-2 border-gray-800 pb-4">
                        <h1 class="text-2xl font-bold uppercase tracking-widest">KUPVA BB</h1>
                        <h2 class="text-xl font-bold uppercase mt-1">PT. BINA SUKSES VALASINDO</h2>
                        <p class="text-sm mt-1">Laporan Mutasi Stok {{ $type }}</p>
                        <p class="text-sm font-bold mt-1">
                            @if($type === 'Harian')
                                Tanggal: {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
                            @else
                                Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
                            @endif
                        </p>
                    </div>

                    <div class="mb-4 no-print text-center font-bold text-lg text-gray-700">
                        Mutasi Stok {{ $type }}: 
                        @if($type === 'Harian')
                            {{ \Carbon\Carbon::parse($date)->format('d F Y') }}
                        @else
                            {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                        @endif
                    </div>

                    @if(count($reportData) > 0)
                        <table class="w-full text-left border-collapse table-auto mt-4">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-3 text-sm font-bold text-gray-700 uppercase border border-gray-300 print:border-gray-800">Mata Uang</th>
                                    <th class="px-4 py-3 text-sm font-bold text-gray-700 uppercase border border-gray-300 print:border-gray-800 text-right">Masuk (Beli)</th>
                                    <th class="px-4 py-3 text-sm font-bold text-gray-700 uppercase border border-gray-300 print:border-gray-800 text-right">Keluar (Jual)</th>
                                    <th class="px-4 py-3 text-sm font-bold text-gray-700 uppercase border border-gray-300 print:border-gray-800 text-center">Koreksi Admin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $totalMasuk = 0;
                                    $totalKeluar = 0;
                                @endphp
                                @foreach($reportData as $row)
                                    @php
                                        $totalMasuk += $row['masuk'];
                                        $totalKeluar += $row['keluar'];
                                    @endphp
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-bold border border-gray-300 print:border-gray-800">{{ $row['code'] }}</td>
                                        <td class="px-4 py-3 text-sm text-right border border-gray-300 print:border-gray-800 text-green-600 font-bold print:text-black">
                                            {{ $row['masuk'] > 0 ? number_format($row['masuk'], 0, ',', '.') : '-' }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-right border border-gray-300 print:border-gray-800 text-indigo-600 font-bold print:text-black">
                                            {{ $row['keluar'] > 0 ? number_format($row['keluar'], 0, ',', '.') : '-' }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-center border border-gray-300 print:border-gray-800 text-red-500 print:text-black">
                                            {{ $row['koreksi'] }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-gray-200 print:bg-gray-100">
                                    <td class="px-4 py-3 text-sm font-bold text-right border border-gray-300 print:border-gray-800">TOTAL:</td>
                                    <td class="px-4 py-3 text-sm text-right border border-gray-300 print:border-gray-800 text-green-700 font-bold print:text-black">
                                        {{ $totalMasuk > 0 ? number_format($totalMasuk, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-right border border-gray-300 print:border-gray-800 text-indigo-700 font-bold print:text-black">
                                        {{ $totalKeluar > 0 ? number_format($totalKeluar, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 border border-gray-300 print:border-gray-800"></td>
                                </tr>
                            </tfoot>
                        </table>
                    @else
                        <div class="text-center p-8 text-gray-500 bg-gray-50 rounded border print:border-none print:bg-transparent">
                            Tidak ada transaksi mutasi (keluar/masuk) pada tanggal ini.
                        </div>
                    @endif

                    <!-- Bagian Tanda Tangan (Hanya muncul saat print) -->
                    <div class="hidden print:flex mt-12 justify-end w-full text-center text-sm">
                        <div class="w-1/3">
                            <p class="mb-16">Disetujui Oleh,</p>
                            <p class="font-bold border-b border-black inline-block px-8 pb-1">Direktur / Manajer</p>
                        </div>
                        <div class="w-1/3">
                            <p class="mb-16">Dibuat Oleh,</p>
                            <p class="font-bold border-b border-black inline-block px-8 pb-1">Kasir</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Script Print Khusus -->
    <script>
        // Auto print saat halaman dibuka jika ada query string ?print=1
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if(urlParams.has('print')) {
                setTimeout(() => window.print(), 500); // Wait a bit for font loading
            }
        });
    </script>
    
    <style>
        @media print {
            body * {
                visibility: hidden;
                background: white !important;
            }
            #print-area, #print-area * {
                visibility: visible;
            }
            #print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                margin: 0;
                padding: 10px;
                border: none;
                box-shadow: none;
            }
            @page {
                size: A4;
                margin: 1cm;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</x-app-layout>
