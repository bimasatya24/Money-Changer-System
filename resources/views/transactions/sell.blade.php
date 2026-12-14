<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Form Penjualan Valas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <!-- Menampilkan Pesan Error Jika Ada -->
                    @if ($errors->any())
                        <div class="p-4 mb-4 text-red-700 bg-red-100 rounded-lg">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>- {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Form Input -->
                    <form action="{{ route('transactions.store') }}" method="POST" id="sell-form">
                        @csrf
                        <input type="hidden" name="type" value="sell">

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700">Metode Pembayaran</label>
                            <select name="payment_method" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm md:w-1/3 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="cash">Cash</option>
                                <option value="transfer">Transfer</option>
                            </select>
                        </div>

                        <div id="items-container">
                            <div class="p-4 mb-4 bg-gray-50 border border-gray-200 rounded-md valas-row relative pt-8 md:pt-4">
                                <!-- Tombol Hapus -->
                                <button type="button" class="absolute top-2 right-2 text-red-500 hover:text-red-700 remove-row-btn transition bg-white rounded-full p-1 shadow-sm border border-red-100" style="display: none;" title="Hapus Baris">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                                    <!-- Kolom 1 -->
                                    <div class="space-y-4">
                                        <!-- Pilih Mata Uang -->
                                        <div class="w-full">
                                            <label class="block text-sm font-medium text-gray-700">Mata Uang</label>
                                            <select name="items[0][currency_id]" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm currency-select focus:border-indigo-500 focus:ring-indigo-500">
                                                <option value="" disabled selected>-- Pilih Valas --</option>
                                                @foreach($currencies as $currency)
                                                    <option value="{{ $currency->id }}" data-stock="{{ $currency->stock->amount ?? 0 }}">
                                                        {{ $currency->code }} - {{ $currency->name }} (Stok: {{ number_format($currency->stock->amount ?? 0, 0, ',', '.') }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            <span class="block mt-1 text-xs font-bold text-indigo-600 stock-display"></span>
                                        </div>

                                        <!-- Input Kurs Jual (Tanpa Desimal) -->
                                        <div class="w-full">
                                            <label class="block text-sm font-medium text-gray-700">Kurs Jual (IDR)</label>
                                            <input type="number" name="items[0][rate]" min="0" step="any" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm rate-input focus:border-indigo-500 focus:ring-indigo-500" placeholder="Contoh: 16500.50">
                                            <span class="block mt-1 text-xs font-medium text-blue-600 offer-rate-display">Batas Penawaran: -</span>
                                        </div>
                                    </div>

                                    <!-- Kolom 2 -->
                                    <div class="space-y-4">
                                        <!-- Input Budget (IDR) -->
                                        <div class="w-full">
                                            <label class="block text-sm font-medium text-gray-700">Punya Budget (IDR)?</label>
                                            <input type="number" min="0" step="any" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm budget-input focus:border-indigo-500 focus:ring-indigo-500" placeholder="Ketik nominal uang...">
                                            <span class="block mt-1 text-xs text-gray-500">Otomatis hitung jumlah.</span>
                                        </div>

                                        <!-- Input Jumlah (Tanpa Desimal) -->
                                        <div class="w-full">
                                            <label class="block text-sm font-medium text-gray-700">Jumlah (Amount)</label>
                                            <input type="number" name="items[0][amount]" min="1" step="1" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm amount-input focus:border-indigo-500 focus:ring-indigo-500" placeholder="Contoh: 100">
                                            <span class="block mt-1 text-xs text-red-600 font-semibold amount-warning"></span>
                                        </div>

                                        <!-- Hasil Perhitungan Otomatis -->
                                        <div class="w-full">
                                            <label class="block text-sm font-medium text-gray-700">Subtotal (IDR)</label>
                                            <input type="text" readonly class="block w-full mt-1 font-bold text-gray-600 bg-gray-100 border-gray-300 rounded-md shadow-sm subtotal-input" value="0">
                                        </div>

                                        <!-- Kembalian -->
                                        <div class="w-full change-container" style="display: none;">
                                            <label class="block text-sm font-medium text-gray-700">Kembalian (IDR)</label>
                                            <input type="text" readonly class="block w-full mt-1 font-bold text-green-600 bg-green-50 border-green-300 rounded-md shadow-sm change-input" value="0">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-between items-center mt-6">
                            <button type="button" id="add-row-btn" class="px-4 py-2 text-sm font-bold text-gray-700 bg-gray-200 rounded hover:bg-gray-300">
                                + Tambah Valas
                            </button>
                            
                            <div class="text-right">
                                <label class="block text-sm font-medium text-gray-700">Total Terima dari Nasabah (IDR)</label>
                                <input type="text" id="grand_total" readonly class="block w-full mt-1 text-lg font-bold text-right text-gray-800 bg-gray-100 border-gray-300 rounded-md shadow-sm" value="Rp 0">
                            </div>
                        </div>

                        <div class="flex justify-end mt-6">
                            <button type="submit" id="submit-btn" class="px-4 py-2 font-bold text-white bg-indigo-600 rounded hover:bg-indigo-700">
                                Simpan Transaksi Penjualan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- Script Kalkulasi & Validasi Stok Otomatis -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('items-container');
            const addRowBtn = document.getElementById('add-row-btn');
            const grandTotalInput = document.getElementById('grand_total');
            const submitBtn = document.getElementById('submit-btn');

            const formatRupiah = (number) => {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 2
                }).format(number);
            };

            function calculateAndValidate() {
                let grandTotal = 0;
                let hasError = false;
                
                const rows = document.querySelectorAll('.valas-row');
                
                rows.forEach(row => {
                    const currencySelect = row.querySelector('.currency-select');
                    const amountInput = row.querySelector('.amount-input');
                    const rateInput = row.querySelector('.rate-input');
                    const subtotalInput = row.querySelector('.subtotal-input');
                    const stockDisplay = row.querySelector('.stock-display');
                    const amountWarning = row.querySelector('.amount-warning');
                    const offerRateDisplay = row.querySelector('.offer-rate-display');

                    const selectedOption = currencySelect.options[currencySelect.selectedIndex];
                    let currentStock = 0;

                    if (selectedOption && currencySelect.value) {
                        currentStock = parseInt(selectedOption.getAttribute('data-stock')) || 0;
                        stockDisplay.textContent = `Stok Tersedia: ${currentStock.toLocaleString('id-ID')} jumlah valas`;
                        amountInput.max = currentStock;
                    } else {
                        stockDisplay.textContent = '';
                        amountInput.removeAttribute('max');
                    }

                    const amount = parseInt(amountInput.value) || 0;
                    const rate = parseFloat(rateInput.value) || 0;
                    
                    if (amount > currentStock) {
                        amountWarning.textContent = `⚠️ Jumlah melebihi stok yang tersedia (${currentStock})!`;
                        hasError = true;
                    } else {
                        amountWarning.textContent = '';
                    }

                    if (rate > 0) {
                        const offerRate = rate - (rate * 0.01); 
                        offerRateDisplay.textContent = 'Batas Penawaran 1%: ' + formatRupiah(offerRate);
                    } else {
                        offerRateDisplay.textContent = 'Batas Penawaran: -';
                    }

                    const subtotal = amount * rate;
                    subtotalInput.value = formatRupiah(subtotal);
                    grandTotal += subtotal;

                    const budgetInput = row.querySelector('.budget-input');
                    const changeContainer = row.querySelector('.change-container');
                    const changeInput = row.querySelector('.change-input');
                    const budget = parseFloat(budgetInput.value) || 0;
                    
                    if (budget > 0) {
                        const change = budget - subtotal;
                        changeInput.value = formatRupiah(change > 0 ? change : 0);
                        changeContainer.style.display = 'block';
                    } else {
                        changeContainer.style.display = 'none';
                        changeInput.value = '0';
                    }
                });

                grandTotalInput.value = formatRupiah(grandTotal);

                if (hasError) {
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }

            function attachEventListeners(row) {
                const currencySelect = row.querySelector('.currency-select');
                const budgetInput = row.querySelector('.budget-input');
                const amountInput = row.querySelector('.amount-input');
                const rateInput = row.querySelector('.rate-input');
                const removeBtn = row.querySelector('.remove-row-btn');

                currencySelect.addEventListener('change', calculateAndValidate);
                amountInput.addEventListener('input', function() {
                    // Jika user mengisi manual amount, kosongkan budget agar tidak konflik
                    if (this.value) {
                        budgetInput.value = '';
                    }
                    calculateAndValidate();
                });
                
                budgetInput.addEventListener('input', function() {
                    const budget = parseFloat(this.value) || 0;
                    const rate = parseFloat(rateInput.value) || 0;
                    if (rate > 0 && budget > 0) {
                        const amount = Math.floor(budget / rate);
                        amountInput.value = amount;
                        calculateAndValidate();
                    }
                });

                rateInput.addEventListener('input', function() {
                    // Saat rate diubah, jika budget terisi, re-calculate amount
                    const budget = parseFloat(budgetInput.value) || 0;
                    if (budget > 0) {
                        const rate = parseFloat(this.value) || 0;
                        if (rate > 0) {
                            amountInput.value = Math.floor(budget / rate);
                        }
                    }
                    calculateAndValidate();
                });
                
                removeBtn.addEventListener('click', function() {
                    row.remove();
                    updateRowIndices();
                    calculateAndValidate();
                    toggleRemoveButtons();
                });
            }

            function updateRowIndices() {
                const rows = document.querySelectorAll('.valas-row');
                rows.forEach((row, index) => {
                    const select = row.querySelector('select[name^="items"]');
                    const amount = row.querySelector('input[name^="items"][name$="[amount]"]');
                    const rate = row.querySelector('input[name^="items"][name$="[rate]"]');
                    
                    select.name = `items[${index}][currency_id]`;
                    amount.name = `items[${index}][amount]`;
                    rate.name = `items[${index}][rate]`;
                });
            }

            function toggleRemoveButtons() {
                const rows = document.querySelectorAll('.valas-row');
                rows.forEach(row => {
                    const removeBtn = row.querySelector('.remove-row-btn');
                    if (rows.length > 1) {
                        removeBtn.style.display = 'block';
                    } else {
                        removeBtn.style.display = 'none';
                    }
                });
            }

            addRowBtn.addEventListener('click', function() {
                const firstRow = document.querySelector('.valas-row');
                const newRow = firstRow.cloneNode(true);
                
                // Clear inputs
                newRow.querySelector('select').selectedIndex = 0;
                newRow.querySelector('.budget-input').value = '';
                newRow.querySelector('.amount-input').value = '';
                newRow.querySelector('.rate-input').value = '';
                newRow.querySelector('.subtotal-input').value = '0';
                newRow.querySelector('.stock-display').textContent = '';
                newRow.querySelector('.amount-warning').textContent = '';
                newRow.querySelector('.offer-rate-display').textContent = 'Batas Penawaran: -';
                
                const changeContainer = newRow.querySelector('.change-container');
                if(changeContainer) changeContainer.style.display = 'none';
                const changeInput = newRow.querySelector('.change-input');
                if(changeInput) changeInput.value = '0';
                
                container.appendChild(newRow);
                attachEventListeners(newRow);
                updateRowIndices();
                toggleRemoveButtons();
                calculateAndValidate();
            });

            // Attach to initial row
            attachEventListeners(document.querySelector('.valas-row'));
        });
    </script>
</x-app-layout>
