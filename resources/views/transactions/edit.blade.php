<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Edit Transaksi #' . $transaction->id) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <!-- Warning Alert -->
                    <div class="p-4 mb-6 text-yellow-800 bg-yellow-50 rounded-lg border border-yellow-200">
                        <h4 class="font-bold flex items-center mb-1">
                            ⚠️ PENTING: Tindakan Admin
                        </h4>
                        <p class="text-sm">
                            Mengubah nilai transaksi ini akan memicu <strong>kalkulasi ulang otomatis pada antrean persediaan FIFO</strong> dan total stok fisik untuk mata uang yang bersangkutan. Pastikan input yang Anda masukkan sudah benar.
                        </p>
                    </div>

                    <!-- Menampilkan Pesan Error Jika Ada -->
                    @if ($errors->any())
                        <div class="p-4 mb-6 text-red-700 bg-red-100 rounded-lg">
                            <ul class="list-disc pl-5 text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Form Input -->
                    <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                            <!-- Pilih Mata Uang -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Mata Uang</label>
                                <select name="currency_id" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    @foreach($currencies as $currency)
                                        <option value="{{ $currency->id }}" {{ $transaction->currency_id == $currency->id ? 'selected' : '' }}>
                                            {{ $currency->code }} - {{ $currency->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Jenis Transaksi -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Jenis Transaksi</label>
                                <select name="type" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    <option value="buy" {{ $transaction->type == 'buy' ? 'selected' : '' }}>BUY (Pembelian dari Nasabah)</option>
                                    <option value="sell" {{ $transaction->type == 'sell' ? 'selected' : '' }}>SELL (Penjualan ke Nasabah)</option>
                                </select>
                            </div>

                            <!-- Input Jumlah (Tanpa Desimal) -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Jumlah (Amount / Valas)</label>
                                <input type="number" name="amount" id="amount" min="1" step="1" required 
                                       value="{{ $transaction->amount }}"
                                       class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" placeholder="Contoh: 100">
                            </div>

                            <!-- Input Kurs (Tanpa Desimal) -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Kurs / Rate (IDR)</label>
                                <input type="number" name="rate" id="rate" min="0" step="any" required 
                                       value="{{ (float) $transaction->rate }}"
                                       class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" placeholder="Contoh: 15500.50">
                            </div>

                            <!-- Hasil Perhitungan Otomatis -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-700">Total Rupiah (IDR)</label>
                                <input type="text" id="total_idr" readonly 
                                       class="block w-full mt-1 font-bold text-gray-600 bg-gray-100 border-gray-300 rounded-md shadow-sm text-base" 
                                       value="Rp {{ number_format($transaction->total_idr, 0, ',', '.') }}">
                            </div>

                        </div>

                        <div class="flex justify-between items-center mt-8 pt-4 border-t">
                            <a href="{{ route('transactions.history') }}" class="px-4 py-2 text-sm font-bold text-gray-700 bg-gray-200 rounded hover:bg-gray-300 transition">
                                Kembali ke Riwayat
                            </a>
                            <button type="submit" class="px-6 py-2 font-bold text-white bg-indigo-600 rounded hover:bg-indigo-700 transition">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- Script Kalkulasi Otomatis -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const amountInput = document.getElementById('amount');
            const rateInput = document.getElementById('rate');
            const totalIdrInput = document.getElementById('total_idr');

            function calculateTotal() {
                const amount = parseInt(amountInput.value) || 0;
                const rate = parseFloat(rateInput.value) || 0;
                const total = amount * rate;

                totalIdrInput.value = new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 2
                }).format(total);
            }

            amountInput.addEventListener('input', calculateTotal);
            rateInput.addEventListener('input', calculateTotal);
        });
    </script>
</x-app-layout>
