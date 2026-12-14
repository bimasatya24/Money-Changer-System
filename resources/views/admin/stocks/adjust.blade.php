<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Koreksi Stok Manual (Adjustment)') }}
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

                    <div class="mb-6 p-4 bg-yellow-50 text-yellow-800 rounded-lg border border-yellow-200 text-sm">
                        💡 <strong>Catatan Keamanan:</strong> Koreksi stok manual ini hanya boleh dilakukan oleh Admin untuk memperbaiki selisih saldo fisik valas di brankas dengan saldo sistem. Setiap perubahan akan langsung memperbarui nominal stok aktif.
                    </div>

                    <!-- Form Input -->
                    <form action="{{ route('stocks.update') }}" method="POST">
                        @csrf

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">

                            <!-- Pilih Mata Uang -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Pilih Mata Uang</label>
                                <select name="currency_id" id="currency_id" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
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
                            <div>
                                <label for="amount" class="block text-sm font-medium text-gray-700">
                                    Stok Fisik Baru (Jumlah Valas)
                                    <span class="text-xs text-gray-500" id="current-amount-label"></span>
                                </label>
                                <input type="number" name="amount" id="amount" min="0" step="1" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Masukkan jumlah valas">
                            </div>

                            <!-- Input Average Cost Baru -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">
                                    Harga Modal Rata-rata Baru (IDR)
                                    <span class="text-xs text-gray-500" id="current-avg-cost-label"></span>
                                </label>
                                <input type="number" name="avg_cost" id="avg_cost" min="0" step="any" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Masukkan modal IDR (contoh: 15400.50)">
                            </div>

                        </div>

                        <div class="flex justify-end mt-6 space-x-2">
                            <a href="{{ route('stocks.index') }}" class="px-4 py-2 font-bold text-gray-700 bg-gray-200 rounded hover:bg-gray-300">
                                Batal
                            </a>
                            <button type="submit" class="px-4 py-2 font-bold text-white bg-red-600 rounded hover:bg-red-700">
                                Simpan Penyesuaian Stok
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- Script Populate Current Values -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const currencySelect = document.getElementById('currency_id');
            const amountInput = document.getElementById('amount');
            const avgCostInput = document.getElementById('avg_cost');
            
            const currentAmountLabel = document.getElementById('current-amount-label');
            const currentAvgCostLabel = document.getElementById('current-avg-cost-label');

            currencySelect.addEventListener('change', function() {
                const selectedOption = currencySelect.options[currencySelect.selectedIndex];
                if (selectedOption && currencySelect.value) {
                    const currentAmount = selectedOption.getAttribute('data-amount') || 0;
                    const currentAvgCost = selectedOption.getAttribute('data-avg-cost') || 0;

                    // Isi value input secara default dengan nilai saat ini
                    amountInput.value = currentAmount;
                    avgCostInput.value = currentAvgCost;

                    // Update label bantuan
                    currentAmountLabel.textContent = `(Saat ini: ${parseInt(currentAmount).toLocaleString('id-ID')})`;
                    currentAvgCostLabel.textContent = `(Saat ini: Rp ${parseInt(currentAvgCost).toLocaleString('id-ID')})`;
                } else {
                    amountInput.value = '';
                    avgCostInput.value = '';
                    currentAmountLabel.textContent = '';
                    currentAvgCostLabel.textContent = '';
                }
            });
        });
    </script>
</x-app-layout>
