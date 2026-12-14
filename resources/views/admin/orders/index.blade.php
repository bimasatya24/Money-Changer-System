@include('layout.header')

<main class="container mx-auto px-4 py-8 max-w-7xl font-verdana">

    {{-- Top Action Toolbar --}}
    <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4 bg-white rounded-2xl shadow-sm border border-gray-200 p-4 md:p-5 mb-6">
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-semibold bg-blue-100 text-blue-800">
                <i class="fa-solid fa-clipboard-list mr-1.5"></i> Pemesanan Valas Online
            </span>
            <span class="text-sm text-gray-600">
                Halo, <strong class="text-gray-800">{{ Auth::user()->name ?? 'Admin' }}</strong>
            </span>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 w-full lg:w-auto">
            <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center justify-center gap-2 bg-blue-600 text-white font-semibold text-sm py-2.5 px-4 rounded-xl shadow-sm transition-all">
                <i class="fa-solid fa-inbox"></i>
                <span>Data Pemesan</span>
                @if($pendingOrdersCount > 0)
                    <span class="px-2 py-0.5 text-xs font-bold bg-amber-400 text-gray-900 rounded-full animate-pulse">
                        {{ $pendingOrdersCount }}
                    </span>
                @endif
            </a>
            <a href="{{ route('admin.index') }}" class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-sm py-2.5 px-4 rounded-xl transition-all">
                <i class="fa-solid fa-file-excel text-emerald-600"></i>
                <span>Upload Kurs Excel</span>
            </a>
            <a href="{{ route('stocks.index') }}" class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-sm py-2.5 px-4 rounded-xl transition-all">
                <i class="fa-solid fa-boxes-stacked text-blue-600"></i>
                <span>Stok Barang</span>
            </a>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm py-2.5 px-4 rounded-xl shadow-sm hover:shadow transition-all">
                <i class="fa-solid fa-cash-register"></i>
                <span>Kasir & Transaksi</span>
            </a>
            <form action="{{ route('customer.logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="inline-flex items-center justify-center gap-1.5 bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-sm py-2.5 px-3 rounded-xl transition-all cursor-pointer">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </div>

    {{-- Notifikasi Flash Message --}}
    @if (session('success'))
        <div class="flex items-start gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-4 mb-6 shadow-sm animate-fadeIn">
            <i class="fa-solid fa-circle-check text-emerald-600 text-lg mt-0.5"></i>
            <div class="flex-1">
                <p class="font-bold text-sm">Berhasil!</p>
                <p class="text-xs mt-0.5 text-emerald-700">{{ session('success') }}</p>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 text-sm">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    @if (session('info'))
        <div class="flex items-start gap-3 bg-sky-50 border border-sky-200 text-sky-800 rounded-2xl p-4 mb-6 shadow-sm">
            <i class="fa-solid fa-circle-info text-sky-600 text-lg mt-0.5"></i>
            <div class="flex-1">
                <p class="font-bold text-sm">Informasi</p>
                <p class="text-xs mt-0.5 text-sky-700">{{ session('info') }}</p>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-sky-500 hover:text-sky-700 text-sm">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    {{-- Kartu Ringkasan Statistik --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Card 1: Total Pemesanan --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-4 md:p-5 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Total Pesanan</p>
                <h3 class="text-2xl font-black text-gray-800 mt-1">{{ number_format($totalOrdersCount, 0, ',', '.') }}</h3>
                <span class="text-[11px] text-gray-500">Semua pesanan masuk</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
        </div>

        {{-- Card 2: Menunggu Pengambilan --}}
        <div class="bg-amber-50/70 rounded-2xl shadow-sm border border-amber-200 p-4 md:p-5 flex items-center justify-between">
            <div>
                <p class="text-xs text-amber-800 font-semibold uppercase tracking-wider">Menunggu Diambil</p>
                <h3 class="text-2xl font-black text-amber-900 mt-1">{{ number_format($pendingOrdersCount, 0, ',', '.') }}</h3>
                <span class="text-[11px] text-amber-700">Perlu diserahkan</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-clock"></i>
            </div>
        </div>

        {{-- Card 3: Sudah Diambil --}}
        <div class="bg-emerald-50/70 rounded-2xl shadow-sm border border-emerald-200 p-4 md:p-5 flex items-center justify-between">
            <div>
                <p class="text-xs text-emerald-800 font-semibold uppercase tracking-wider">Sudah Diambil</p>
                <h3 class="text-2xl font-black text-emerald-900 mt-1">{{ number_format($completedOrdersCount, 0, ',', '.') }}</h3>
                <span class="text-[11px] text-emerald-700">Selesai diserahkan</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>

        {{-- Card 4: Hari Ini --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-4 md:p-5 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Pesanan Hari Ini</p>
                <h3 class="text-2xl font-black text-indigo-700 mt-1">{{ number_format($todayOrdersCount, 0, ',', '.') }}</h3>
                <span class="text-[11px] text-gray-500">{{ now()->translatedFormat('d F Y') }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-calendar-day"></i>
            </div>
        </div>
    </div>

    {{-- Section Filter & Pencarian --}}
    <section class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5 md:p-6 mb-6">
        <form method="GET" action="{{ route('admin.orders.index') }}" id="filterForm">

            {{-- Tab Cepat Status --}}
            <div class="flex flex-wrap items-center gap-2 mb-5 pb-4 border-b border-gray-100">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider mr-2">Filter Status:</span>
                
                <a href="{{ request()->fullUrlWithQuery(['status' => 'all']) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ request('status', 'all') === 'all' ? 'bg-blue-600 text-white shadow-sm' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    Semua ({{ $totalOrdersCount }})
                </a>

                <a href="{{ request()->fullUrlWithQuery(['status' => 'pending']) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 {{ request('status') === 'pending' ? 'bg-amber-500 text-white shadow-sm' : 'bg-amber-50 text-amber-800 hover:bg-amber-100' }}">
                    <i class="fa-solid fa-clock"></i>
                    <span>Menunggu Pengambilan ({{ $pendingOrdersCount }})</span>
                </a>

                <a href="{{ request()->fullUrlWithQuery(['status' => 'completed']) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 {{ request('status') === 'completed' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }}">
                    <i class="fa-solid fa-check-circle"></i>
                    <span>Sudah Diambil ({{ $completedOrdersCount }})</span>
                </a>
                <input type="hidden" name="status" value="{{ request('status', 'all') }}">
            </div>

            {{-- Form Input Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">

                {{-- Keyword Search --}}
                <div class="lg:col-span-4">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        <i class="fa-solid fa-magnifying-glass text-gray-400 mr-1"></i> Pencarian
                    </label>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari Nama KTP, NIK, No. HP, ID..."
                           class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-xs font-semibold text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                {{-- Jenis Transaksi --}}
                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Jenis Valas
                    </label>
                    <select name="transaction_type"
                            class="w-full px-3 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-xs font-semibold text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="all" {{ request('transaction_type') === 'all' ? 'selected' : '' }}>Semua Jenis</option>
                        <option value="buy" {{ request('transaction_type') === 'buy' ? 'selected' : '' }}>Pelanggan Beli</option>
                        <option value="sell" {{ request('transaction_type') === 'sell' ? 'selected' : '' }}>Pelanggan Jual</option>
                    </select>
                </div>

                {{-- Filter Mata Uang --}}
                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Mata Uang
                    </label>
                    <select name="currency"
                            class="w-full px-3 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-xs font-semibold text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="all">Semua Valuta</option>
                        @foreach ($availableCurrencies as $curr)
                            <option value="{{ $curr }}" {{ request('currency') === $curr ? 'selected' : '' }}>
                                {{ Lang::has('currency.' . $curr) ? __('currency.' . $curr) : $curr }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tanggal Mulai --}}
                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Dari Tanggal
                    </label>
                    <input type="date"
                           name="start_date"
                           value="{{ request('start_date') }}"
                           class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-xl text-xs font-semibold text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                {{-- Tanggal Selesai & Tombol --}}
                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Sampai Tanggal
                    </label>
                    <input type="date"
                           name="end_date"
                           value="{{ request('end_date') }}"
                           class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-xl text-xs font-semibold text-gray-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

            </div>

            {{-- Action Buttons --}}
            <div class="flex items-center justify-end gap-2.5 mt-4 pt-3 border-t border-gray-100">
                <a href="{{ route('admin.orders.index') }}"
                   class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl text-xs font-bold transition-all">
                    <i class="fa-solid fa-rotate-left mr-1"></i> Reset
                </a>
                <button type="submit"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm hover:shadow flex items-center gap-1.5 cursor-pointer">
                    <i class="fa-solid fa-filter"></i>
                    <span>Terapkan Filter</span>
                </button>
            </div>

        </form>
    </section>

    {{-- Section Tabel Data Pemesan --}}
    <section class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-8">

        <div class="p-5 md:p-6 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-3 bg-gray-50/50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div>
                    <h2 class="font-bold text-gray-800 text-base md:text-lg">
                        Daftar Orang Yang Sudah Memesan Valas
                    </h2>
                    <p class="text-xs text-gray-500">
                        Total menampilkan <strong class="text-gray-700">{{ $orders->total() }}</strong> data pemesanan
                    </p>
                </div>
            </div>

            <div class="text-xs text-gray-500 flex items-center gap-2">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-amber-400"></span> Menunggu Pengambilan
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-emerald-500 ml-2"></span> Sudah Diambil
            </div>
        </div>

        @if ($orders->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100/80 text-gray-700 text-xs font-bold uppercase tracking-wider border-b border-gray-200">
                            <th class="py-3.5 px-4 text-center w-12">#</th>
                            <th class="py-3.5 px-4">No. Pesanan & Waktu</th>
                            <th class="py-3.5 px-4">Data Pemesan (KTP)</th>
                            <th class="py-3.5 px-4">Rincian Valas Dipesan</th>
                            <th class="py-3.5 px-4 text-right">Estimasi Total IDR</th>
                            <th class="py-3.5 px-4 text-center">Status Barang</th>
                            <th class="py-3.5 px-4 text-center">Aksi / Konfirmasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-xs md:text-sm">
                        @foreach ($orders as $index => $order)
                            @php
                                $isCompleted = in_array($order->status, ['completed', 'sudah_diambil']);
                                $user = $order->user;
                                $cleanPhone = preg_replace('/[^0-9]/', '', $user->phone ?? '');
                                if (str_starts_with($cleanPhone, '0')) {
                                    $waNumber = '62' . substr($cleanPhone, 1);
                                } else {
                                    $waNumber = $cleanPhone;
                                }
                            @endphp

                            <tr class="hover:bg-blue-50/40 transition-colors {{ $isCompleted ? 'bg-gray-50/30' : 'bg-white' }}">

                                {{-- Nomor Urut --}}
                                <td class="py-4 px-4 text-center font-bold text-gray-500">
                                    {{ $orders->firstItem() + $index }}
                                </td>

                                {{-- ID & Waktu Pesanan --}}
                                <td class="py-4 px-4">
                                    <div class="font-black text-gray-800 text-sm">
                                        #{{ $order->id }}
                                    </div>
                                    <div class="text-[11px] text-gray-500 mt-0.5">
                                        {{ $order->created_at->format('d/m/Y H:i') }} WIB
                                    </div>
                                    <div class="text-[10px] text-blue-600 font-semibold mt-0.5">
                                        {{ $order->created_at->diffForHumans() }}
                                    </div>
                                </td>

                                {{-- Data Pemesan (KTP) --}}
                                <td class="py-4 px-4">
                                    <div class="font-bold text-gray-900 text-sm flex items-center gap-1.5">
                                        <span>{{ $user->ktp_name ?? $user->name ?? 'Anonim' }}</span>
                                    </div>
                                    <div class="text-[11px] text-gray-600 mt-0.5">
                                        NIK: <span class="font-mono font-medium">{{ $user->nik ?? '-' }}</span>
                                    </div>
                                    @if (!empty($user->phone))
                                        <div class="mt-1 flex items-center gap-1.5">
                                            <a href="https://wa.me/{{ $waNumber }}?text=Halo%20{{ urlencode($user->ktp_name ?? $user->name) }}%2C%20mengenai%20pesanan%20valas%20%23{{ $order->id }}%20di%20PT%20Bina%20Sukses%20Valasindo..."
                                               target="_blank"
                                               class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-[11px] font-bold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition-colors border border-emerald-200"
                                               title="Chat via WhatsApp">
                                                <i class="fa-brands fa-whatsapp text-emerald-600"></i>
                                                <span>{{ $user->phone }}</span>
                                            </a>
                                        </div>
                                    @endif
                                    <div class="text-[11px] text-gray-500 mt-1 line-clamp-1" title="{{ $user->ktp_address }}">
                                        <i class="fa-solid fa-map-pin text-gray-400 mr-1"></i>{{ $user->kelurahan_desa ?? '' }}, {{ $user->kecamatan ?? '' }}
                                    </div>
                                </td>

                                {{-- Rincian Valas Dipesan --}}
                                <td class="py-4 px-4">
                                    @if ($order->items && $order->items->count() > 0)
                                        <div class="space-y-1.5 max-w-xs">
                                            @foreach ($order->items as $item)
                                                @php
                                                    $isBuy = $item->transaction_type === 'buy';
                                                    $badgeBg = $isBuy ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-blue-50 text-blue-700 border-blue-200';
                                                @endphp
                                                <div class="flex items-center gap-1.5 flex-wrap text-xs">
                                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-black uppercase border {{ $badgeBg }}">
                                                        {{ $isBuy ? 'Beli' : 'Jual' }}
                                                    </span>
                                                    <span class="font-bold text-gray-800">
                                                        {{ number_format($item->amount, 0, ',', '.') }} {{ $item->currency }}
                                                    </span>
                                                    @if (!empty($item->pecahan))
                                                        <span class="text-[11px] text-gray-500">
                                                            ({{ $item->pecahan }})
                                                        </span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-xs">
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold {{ $order->transaction_type === 'buy' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }}">
                                                {{ strtoupper($order->transaction_type) }}
                                            </span>
                                            <strong class="ml-1 text-gray-800">{{ number_format($order->amount, 0, ',', '.') }} {{ $order->currency }}</strong>
                                        </div>
                                    @endif
                                    <div class="text-[10px] text-gray-500 mt-1 flex items-center gap-1">
                                        <i class="fa-solid fa-location-dot text-rose-500"></i>
                                        <span>{{ $order->pickup_location ?? 'Kantor Tanjung Karang' }}</span>
                                    </div>
                                </td>

                                {{-- Estimasi Total IDR --}}
                                <td class="py-4 px-4 text-right">
                                    <div class="font-bold text-gray-900 text-sm">
                                        Rp {{ number_format($order->total_estimated_idr ?? 0, 0, ',', '.') }}
                                    </div>
                                    <span class="text-[10px] text-gray-500 italic block">
                                        *Kurs sistem terkini
                                    </span>
                                </td>

                                {{-- Status Barang --}}
                                <td class="py-4 px-4 text-center">
                                    @if ($isCompleted)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            <i class="fa-solid fa-circle-check text-emerald-600"></i>
                                            <span>Sudah Diambil</span>
                                        </span>
                                        @if ($order->picked_up_at)
                                            <span class="block text-[10px] text-gray-500 mt-1">
                                                {{ $order->picked_up_at->format('d/m/y H:i') }}
                                            </span>
                                        @endif
                                        @if ($order->confirmer)
                                            <span class="block text-[10px] text-emerald-700 font-medium">
                                                Oleh: {{ $order->confirmer->name }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200 animate-pulse">
                                            <i class="fa-solid fa-clock text-amber-600"></i>
                                            <span>Menunggu Diambil</span>
                                        </span>
                                    @endif
                                </td>

                                {{-- Aksi & Konfirmasi --}}
                                <td class="py-4 px-4 text-center">
                                    <div class="flex flex-col sm:flex-row items-center justify-center gap-1.5">
                                        @if (!$isCompleted)
                                            {{-- Tombol Konfirmasi Pengambilan --}}
                                            <button type="button"
                                                    onclick="openConfirmModal({{ $order->id }}, '{{ addslashes($user->ktp_name ?? $user->name ?? 'Pelanggan') }}', '{{ number_format($order->total_estimated_idr ?? 0, 0, ',', '.') }}')"
                                                    class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs py-1.5 px-3 rounded-lg shadow-sm hover:shadow transition-all cursor-pointer whitespace-nowrap">
                                                <i class="fa-solid fa-check-double"></i>
                                                <span>Konfirmasi Diambil</span>
                                            </button>
                                        @else
                                            {{-- Tombol Undo jika salah klik --}}
                                            <form action="{{ route('admin.orders.undo-pickup', $order->id) }}" method="POST" class="inline" onsubmit="return confirm('Kembalikan status pesanan ini ke Menunggu Pengambilan?')">
                                                @csrf
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1 text-gray-600 hover:text-amber-700 bg-gray-100 hover:bg-amber-50 font-bold text-[11px] py-1 px-2.5 rounded-lg border border-gray-200 transition-colors"
                                                        title="Batal Konfirmasi / Ubah ke Pending">
                                                    <i class="fa-solid fa-rotate-left"></i>
                                                    <span>Batal</span>
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Tombol Detail Pemesan & Cetak --}}
                                        <button type="button"
                                                onclick="openDetailModal({{ json_encode($order) }}, {{ json_encode($user) }})"
                                                class="inline-flex items-center gap-1 bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-xs py-1.5 px-2.5 rounded-lg transition-colors border border-blue-200 cursor-pointer"
                                                title="Lihat Detail Profil KTP & Valas">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>

                                        <a href="{{ route('admin.orders.print', $order->id) }}"
                                           target="_blank"
                                           class="inline-flex items-center gap-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs py-1.5 px-2.5 rounded-lg transition-colors border border-gray-300"
                                           title="Cetak Bukti Pengambilan">
                                            <i class="fa-solid fa-print"></i>
                                        </a>
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination Footer --}}
            <div class="p-4 border-t border-gray-200 bg-gray-50/50 flex flex-col sm:flex-row items-center justify-between gap-3">
                <span class="text-xs text-gray-500 font-medium">
                    Menampilkan {{ $orders->firstItem() }} - {{ $orders->lastItem() }} dari total {{ $orders->total() }} pesanan
                </span>
                <div>
                    {{ $orders->links() }}
                </div>
            </div>
        @else
            {{-- Empty State --}}
            <div class="py-16 px-6 text-center">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-gray-100 text-gray-400 flex items-center justify-center mb-4">
                    <i class="fa-solid fa-inbox text-3xl"></i>
                </div>
                <h3 class="font-bold text-gray-700 text-base">Tidak Ditemukan Data Pemesanan</h3>
                <p class="text-xs text-gray-500 mt-1 max-w-md mx-auto">
                    Belum ada pesanan valas yang cocok dengan filter atau kata kunci pencarian yang dipilih.
                </p>
                <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-1.5 mt-4 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>Tampilkan Semua Pesanan</span>
                </a>
            </div>
        @endif

    </section>

</main>

{{-- MODAL 1: Konfirmasi Barang Sudah Diambil --}}
<div id="confirmPickupModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs p-4 hidden">
    <div class="bg-white rounded-3xl shadow-xl border border-gray-200 max-w-md w-full p-6 relative animate-fadeIn">
        <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl mb-4">
            <i class="fa-solid fa-hand-holding-dollar"></i>
        </div>

        <h3 class="text-lg font-bold text-gray-800">
            Konfirmasi Serah Terima Valas
        </h3>
        <p class="text-xs text-gray-500 mt-1">
            Pastikan pelanggan telah hadir di lokasi dan menunjukkan bukti KTP sebelum menyerahkan uang valuta asing.
        </p>

        <div class="bg-gray-50 rounded-2xl p-4 my-4 border border-gray-100 space-y-1.5 text-xs">
            <div class="flex justify-between">
                <span class="text-gray-500 font-medium">Nomor Pesanan:</span>
                <span class="font-bold text-gray-800" id="modalOrderId">#0</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500 font-medium">Nama Pemesan:</span>
                <span class="font-bold text-gray-800" id="modalCustomerName">-</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500 font-medium">Estimasi Pembayaran:</span>
                <span class="font-bold text-emerald-700" id="modalOrderAmount">Rp 0</span>
            </div>
        </div>

        <form id="confirmPickupForm" method="POST" action="">
            @csrf
            <div class="mb-5">
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                    Catatan Staf / Kasir (Opsional)
                </label>
                <textarea name="admin_notes" rows="2"
                          placeholder="Contoh: Diambil langsung oleh ybs, KTP asli telah diverifikasi."
                          class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-xl text-xs font-semibold text-gray-800 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeConfirmModal()"
                        class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-bold transition-all cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm hover:shadow flex items-center gap-1.5 cursor-pointer">
                    <i class="fa-solid fa-check"></i>
                    <span>Ya, Barang Sudah Diambil</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL 2: Detail Profil Lengkap KTP & Pemesan --}}
<div id="detailProfileModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs p-4 hidden">
    <div class="bg-white rounded-3xl shadow-xl border border-gray-200 max-w-2xl w-full p-6 md:p-8 relative max-h-[90vh] overflow-y-auto animate-fadeIn">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold">
                    <i class="fa-solid fa-id-card"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-base" id="detailModalTitle">Detail Pemesan Valas</h3>
                    <p class="text-xs text-gray-500">Data verifikasi identitas KTP & formulir pesanan</p>
                </div>
            </div>
            <button type="button" onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600 text-lg p-1">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div id="detailModalContent" class="space-y-4 text-xs md:text-sm">
            <!-- Diisi secara dinamis via JS -->
        </div>

        <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-end gap-2.5">
            <button type="button" onclick="closeDetailModal()"
                    class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-bold transition-all cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    function openConfirmModal(orderId, customerName, totalAmount) {
        const form = document.getElementById('confirmPickupForm');
        form.action = `/admin/pemesanan-valas/${orderId}/confirm-pickup`;
        document.getElementById('modalOrderId').innerText = `#${orderId}`;
        document.getElementById('modalCustomerName').innerText = customerName;
        document.getElementById('modalOrderAmount').innerText = `Rp ${totalAmount}`;
        document.getElementById('confirmPickupModal').classList.remove('hidden');
    }

    function closeConfirmModal() {
        document.getElementById('confirmPickupModal').classList.add('hidden');
    }

    function openDetailModal(order, user) {
        document.getElementById('detailModalTitle').innerText = `Detail Pesanan #${order.id} - ${user?.ktp_name || user?.name || 'Pelanggan'}`;

        const itemsHtml = order.items && order.items.length > 0
            ? order.items.map((item, idx) => {
                const isBuy = item.transaction_type === 'buy';
                return `
                    <div class="flex items-center justify-between p-2.5 bg-gray-50 rounded-xl border border-gray-100 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-gray-400">#${idx + 1}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold ${isBuy ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700'}">
                                ${isBuy ? 'BELI' : 'JUAL'}
                            </span>
                            <span class="font-bold text-gray-800">${Number(item.amount).toLocaleString('id-ID')} ${item.currency}</span>
                            ${item.pecahan ? `<span class="text-gray-500">(${item.pecahan})</span>` : ''}
                        </div>
                        <span class="font-bold text-gray-700">Rp ${Number(item.subtotal_idr || 0).toLocaleString('id-ID')}</span>
                    </div>
                `;
            }).join('')
            : `<div class="p-2 text-gray-500">${order.transaction_type} ${order.amount} ${order.currency}</div>`;

        const isCompleted = order.status === 'completed' || order.status === 'sudah_diambil';

        document.getElementById('detailModalContent').innerHTML = `
            <div class="bg-blue-50/60 border border-blue-200 rounded-2xl p-4">
                <h4 class="font-bold text-blue-900 text-xs uppercase tracking-wider mb-2">
                    <i class="fa-solid fa-address-card mr-1"></i> Identitas Pemesan (KTP)
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5 text-xs">
                    <div><span class="text-gray-500">Nama Lengkap (KTP):</span> <strong class="text-gray-800 block">${user?.ktp_name || '-'}</strong></div>
                    <div><span class="text-gray-500">Nomor Induk Kependudukan (NIK):</span> <strong class="text-gray-800 block font-mono">${user?.nik || '-'}</strong></div>
                    <div><span class="text-gray-500">No. WhatsApp / HP:</span> <strong class="text-gray-800 block">${user?.phone || '-'}</strong></div>
                    <div><span class="text-gray-500">Pekerjaan:</span> <strong class="text-gray-800 block">${user?.occupation || '-'}</strong></div>
                    <div class="md:col-span-2"><span class="text-gray-500">Alamat KTP:</span> <strong class="text-gray-800 block">${user?.ktp_address || '-'}</strong></div>
                    <div><span class="text-gray-500">RT / RW:</span> <strong class="text-gray-800 block">${user?.rt_rw || '-'}</strong></div>
                    <div><span class="text-gray-500">Kelurahan / Kecamatan:</span> <strong class="text-gray-800 block">${user?.kelurahan_desa || '-'}, ${user?.kecamatan || '-'}</strong></div>
                </div>
            </div>

            <div class="bg-gray-50 border border-gray-200 rounded-2xl p-4">
                <h4 class="font-bold text-gray-800 text-xs uppercase tracking-wider mb-2">
                    <i class="fa-solid fa-money-bill-transfer mr-1"></i> Rincian Valuta Dipesan
                </h4>
                <div class="space-y-2 mb-3">
                    ${itemsHtml}
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-gray-200 text-xs font-bold">
                    <span class="text-gray-600">Total Estimasi Transaksi:</span>
                    <span class="text-emerald-700 text-sm">Rp ${Number(order.total_estimated_idr || 0).toLocaleString('id-ID')}</span>
                </div>
            </div>

            <div class="bg-gray-50 border border-gray-200 rounded-2xl p-4 text-xs space-y-1.5">
                <div class="flex justify-between">
                    <span class="text-gray-500">Lokasi Pengambilan:</span>
                    <strong class="text-gray-800">${order.pickup_location || 'Kantor Tanjung Karang'}</strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Status Saat Ini:</span>
                    <span class="font-bold ${isCompleted ? 'text-emerald-600' : 'text-amber-600'}">
                        ${isCompleted ? 'Sudah Diambil' : 'Menunggu Pengambilan'}
                    </span>
                </div>
                ${order.admin_notes ? `
                    <div class="pt-2 border-t border-gray-200">
                        <span class="text-gray-500 block">Catatan Staf:</span>
                        <p class="text-gray-700 italic mt-0.5">${order.admin_notes}</p>
                    </div>
                ` : ''}
            </div>
        `;

        document.getElementById('detailProfileModal').classList.remove('hidden');
    }

    function closeDetailModal() {
        document.getElementById('detailProfileModal').classList.add('hidden');
    }
</script>

@include('layout.footer')
