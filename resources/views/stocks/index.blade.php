<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between no-print">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Stok Barang') }}
            </h2>
            <div class="flex items-center space-x-2">
                <button type="button" onclick="openAddCurrencyModal()" class="px-4 py-2 text-sm font-bold text-white bg-green-600 rounded hover:bg-green-700 shadow transition">
                    ➕ Tambah Valas
                </button>

                <div class="relative no-print">
                    <input type="date" id="report-date" value="{{ date('Y-m-d') }}" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2 px-3">
                </div>
                <div class="relative" x-data="{ openPrint: false }">
                    <button @click="openPrint = !openPrint" class="px-4 py-2 text-sm font-bold text-white bg-blue-600 rounded hover:bg-blue-700 shadow transition inline-flex items-center">
                        🖨️ Cetak Laporan Mutasi
                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="openPrint" @click.away="openPrint = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-50 ring-1 ring-black ring-opacity-5" style="display: none;">
                        <div class="py-1">
                            <button onclick="printMutationReport('Harian')" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 font-bold">Cetak Mutasi Harian</button>
                            <button onclick="printMutationReport('Mingguan')" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 font-bold">Cetak Mutasi Mingguan</button>
                            <button onclick="printMutationReport('Bulanan')" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 font-bold">Cetak Mutasi Bulanan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <!-- Header Cetakan (Hanya muncul saat print) -->
    <div class="hidden print:block text-center pb-6 border-b border-gray-300 mb-6 font-sans">
        <h1 class="font-bold text-2xl uppercase tracking-wider text-gray-900">PT. Bina Sukses Valasindo</h1>
        <h2 id="report-title" class="font-bold text-lg uppercase tracking-wide text-gray-600 mt-1">Laporan Stok Harian</h2>
        <p id="report-date-display" class="text-sm font-semibold text-gray-700 mt-1">Tanggal Laporan: {{ date('d/m/Y') }}</p>
        <p class="text-xs text-gray-500 mt-1">Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB</p>
    </div>

    <div class="py-12 print:py-0">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="p-4 mb-4 font-semibold text-green-700 bg-green-100 rounded-lg no-print">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 mb-4 font-semibold text-red-700 bg-red-100 rounded-lg no-print">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Tabel Stok (Layar Penuh) -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg print:shadow-none print:border-0">
                <div class="p-6 overflow-x-auto text-gray-900 print:p-0">
                    <h3 class="font-bold text-lg text-gray-800 mb-4 print:hidden">Daftar Persediaan Valuta Asing</h3>
                    
                    <table class="min-w-full border divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase border">
                                    No
                                </th>
                                <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase border">
                                    Kode Valas
                                </th>
                                <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase border">
                                    Keterangan
                                </th>
                                <th class="px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider border">
                                    Sisa Stok (Jumlah Valas)
                                </th>
                                <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-right text-gray-500 uppercase border">
                                    Total Valuasi (IDR)
                                </th>

                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @php $totalValuation = 0; @endphp
                            @forelse ($stocks as $index => $stock)
                                @php
                                    $val = $stock->amount * $stock->avg_cost;
                                    $totalValuation += $val;
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm text-gray-500 border whitespace-nowrap">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="px-6 py-4 text-sm font-bold text-gray-900 border whitespace-nowrap">
                                        {{ $stock->currency->code }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500 border whitespace-nowrap">
                                        {{ $stock->currency->name }}
                                        @if(str_ends_with($stock->currency->code, 'k'))
                                            <span class="inline-flex px-2 ml-2 text-xs font-semibold leading-5 text-blue-800 bg-blue-100 rounded-full print:hidden">
                                                Pecahan Kecil
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-bold border {{ $stock->amount == 0 ? 'text-gray-400' : 'text-green-600' }}">
                                        {{ number_format($stock->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-right font-bold text-gray-700 border whitespace-nowrap">
                                        Rp {{ number_format($val, 0, ',', '.') }}
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-sm text-center text-gray-500 whitespace-nowrap">
                                        Data stok tidak ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($stocks->isNotEmpty())
                            <tfoot class="bg-gray-50 font-bold">
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-right text-sm border whitespace-nowrap">
                                        TOTAL VALUASI MODAL STOK:
                                    </td>
                                    <td colspan="1" class="px-6 py-4 text-left text-sm text-indigo-700 border whitespace-nowrap">
                                        Rp {{ number_format($totalValuation, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>

                </div>
            </div>

        </div>
    </div>

    <!-- Modal Popup Koreksi Stok Manual (Hanya untuk Admin) -->
    @can('is-admin')
    <div id="correction-modal" class="fixed inset-0 z-50 hidden overflow-y-auto no-print" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" onclick="closeCorrectionModal()"></div>

            <!-- Modal panel -->
            <div class="relative inline-block w-full overflow-hidden text-left align-middle transition-all transform bg-white rounded-lg shadow-xl sm:max-w-lg">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-150">
                    <div class="flex items-center justify-between pb-3 border-b border-gray-200 mb-4">
                        <h3 class="text-lg font-bold text-gray-900" id="form-title">
                            Koreksi Stok Manual
                        </h3>
                        <button type="button" onclick="closeCorrectionModal()" class="text-gray-400 hover:text-gray-500">
                            <span class="sr-only">Tutup</span>
                            <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form action="{{ route('stocks.update') }}" method="POST" id="correction-form">
                        @csrf
                        
                        <!-- Pilih Mata Uang -->
                        <div class="mb-4">
                            <label for="currency_id" class="block text-sm font-medium text-gray-700">Mata Uang</label>
                            <select name="currency_id" id="currency_id" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="" disabled selected>-- Pilih Valas --</option>
                                @foreach($currencies as $currency)
                                    <option value="{{ $currency->id }}" 
                                            data-amount="{{ $currency->stock->amount ?? 0 }}"
                                            data-avg-cost="{{ $currency->stock->avg_cost ?? 0 }}">
                                        {{ $currency->code }} - {{ $currency->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Input Jumlah Baru -->
                        <div class="mb-4">
                            <label for="amount" class="block text-sm font-medium text-gray-700">
                                Stok Fisik Baru (Jumlah Valas)
                                <span class="block text-xs text-gray-400" id="curr-amount-label"></span>
                            </label>
                            <input type="number" name="amount" id="amount" min="0" step="1" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" placeholder="Contoh: 500">
                        </div>

                        <!-- Input Average Cost Baru -->
                        <div class="mb-6">
                            <label for="avg_cost" class="block text-sm font-medium text-gray-700">
                                Modal Rata-rata Baru (IDR)
                                <span class="block text-xs text-gray-400" id="curr-avg-cost-label"></span>
                            </label>
                            <input type="number" name="avg_cost" id="avg_cost" min="0" step="any" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" placeholder="Contoh: 15400.50">
                        </div>

                        <div class="flex justify-end space-x-2 pt-3 border-t border-gray-200">
                            <button type="button" onclick="closeCorrectionModal()" class="px-4 py-2 text-sm font-bold text-gray-700 bg-gray-200 rounded hover:bg-gray-300">
                                Batal
                            </button>
                            <button type="submit" class="px-4 py-2 text-sm font-bold text-white bg-red-600 rounded hover:bg-red-700 shadow">
                                Simpan Koreksi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endcan

    <!-- Modal Popup Tambah Valas Baru -->
    <div id="add-currency-modal" class="fixed inset-0 z-50 hidden overflow-y-auto no-print" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" onclick="closeAddCurrencyModal()"></div>
            <div class="relative inline-block w-full overflow-hidden text-left align-middle transition-all transform bg-white rounded-lg shadow-xl sm:max-w-lg">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-150">
                    <div class="flex items-center justify-between pb-3 border-b border-gray-200 mb-4">
                        <h3 class="text-lg font-bold text-gray-900">
                            Tambah Valas Baru
                        </h3>
                        <button type="button" onclick="closeAddCurrencyModal()" class="text-gray-400 hover:text-gray-500">
                            <span class="sr-only">Tutup</span>
                            <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form action="{{ route('currencies.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="code" class="block text-sm font-medium text-gray-700">Kode Valas</label>
                            <input type="text" name="code" id="code" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm uppercase" placeholder="Contoh: JPY">
                        </div>

                        <div class="mb-6">
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama/Keterangan Valas</label>
                            <input type="text" name="name" id="name" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" placeholder="Contoh: Japanese Yen">
                        </div>

                        <div class="flex justify-end space-x-2 pt-3 border-t border-gray-200">
                            <button type="button" onclick="closeAddCurrencyModal()" class="px-4 py-2 text-sm font-bold text-gray-700 bg-gray-200 rounded hover:bg-gray-300">
                                Batal
                            </button>
                            <button type="submit" class="px-4 py-2 text-sm font-bold text-white bg-green-600 rounded hover:bg-green-700 shadow">
                                Simpan Valas
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function printMutationReport(type) {
            let date = document.getElementById('report-date').value;
            window.open("{{ route('stocks.report') }}?type=" + type + "&date=" + date + "&print=1", "_blank");
        }
    </script>

    <!-- Script Koreksi Stok Terintegrasi -->
    @can('is-admin')
    <script>

        document.addEventListener('DOMContentLoaded', function() {
            const currencySelect = document.getElementById('currency_id');
            const amountInput = document.getElementById('amount');
            const avgCostInput = document.getElementById('avg_cost');
            const currAmountLabel = document.getElementById('curr-amount-label');
            const currAvgCostLabel = document.getElementById('curr-avg-cost-label');

            currencySelect.addEventListener('change', function() {
                const selectedOption = currencySelect.options[currencySelect.selectedIndex];
                if (selectedOption && currencySelect.value) {
                    const currentAmount = selectedOption.getAttribute('data-amount') || 0;
                    const currentAvgCost = selectedOption.getAttribute('data-avg-cost') || 0;

                    amountInput.value = currentAmount;
                    avgCostInput.value = currentAvgCost;

                    currAmountLabel.textContent = `(Saldo saat ini: ${parseInt(currentAmount).toLocaleString('id-ID')} jumlah valas)`;
                    currAvgCostLabel.textContent = `(Modal saat ini: Rp ${parseInt(currentAvgCost).toLocaleString('id-ID')})`;
                } else {
                    amountInput.value = '';
                    avgCostInput.value = '';
                    currAmountLabel.textContent = '';
                    currAvgCostLabel.textContent = '';
                }
            });
        });

        function openCorrectionModal() {
            document.getElementById('correction-modal').classList.remove('hidden');
        }

        function closeCorrectionModal() {
            document.getElementById('correction-modal').classList.add('hidden');
            resetCorrectionForm();
        }

        function selectForCorrection(currencyId, currentAmount, currentAvgCost) {
            const currencySelect = document.getElementById('currency_id');
            const amountInput = document.getElementById('amount');
            const avgCostInput = document.getElementById('avg_cost');
            const currAmountLabel = document.getElementById('curr-amount-label');
            const currAvgCostLabel = document.getElementById('curr-avg-cost-label');

            // Set select option
            currencySelect.value = currencyId;
            
            // Set input values
            amountInput.value = currentAmount;
            avgCostInput.value = currentAvgCost;

            // Set labels
            currAmountLabel.textContent = `(Saldo saat ini: ${parseInt(currentAmount).toLocaleString('id-ID')} jumlah valas)`;
            currAvgCostLabel.textContent = `(Modal saat ini: Rp ${parseInt(currentAvgCost).toLocaleString('id-ID')})`;

            // Open the modal
            openCorrectionModal();

            // Focus and select the amount
            setTimeout(function() {
                amountInput.focus();
                amountInput.select();
            }, 50);
        }

        function resetCorrectionForm() {
            document.getElementById('correction-form').reset();
            document.getElementById('curr-amount-label').textContent = '';
            document.getElementById('curr-avg-cost-label').textContent = '';
        }
    </script>
    @endcan

    <script>
        function openAddCurrencyModal() {
            document.getElementById('add-currency-modal').classList.remove('hidden');
        }

        function closeAddCurrencyModal() {
            document.getElementById('add-currency-modal').classList.add('hidden');
        }
    </script>

    <!-- Style Print Laporan Stok -->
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
            tbody *, tfoot * {
                visibility: visible !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</x-app-layout>
