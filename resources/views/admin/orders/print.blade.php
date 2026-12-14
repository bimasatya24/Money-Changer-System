<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Bukti Serah Terima Valas - Pesanan #{{ $order->id }}</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-gray-100 p-4 md:p-8 font-sans text-gray-900">

    <div class="max-w-2xl mx-auto mb-4 no-print flex items-center justify-between">
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg text-xs font-bold transition">
            &larr; Kembali ke Daftar Pesanan
        </a>
        <button onclick="window.print()" class="inline-flex items-center gap-1.5 px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold shadow transition cursor-pointer">
            Cetak Struk Serah Terima (Print)
        </button>
    </div>

    <div class="max-w-2xl mx-auto bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-gray-200">

        {{-- Kop Surat / Header --}}
        <div class="text-center pb-5 border-b-2 border-gray-800 mb-6">
            <h1 class="text-xl md:text-2xl font-black uppercase tracking-wider text-gray-900">PT BINA SUKSES VALASINDO</h1>
            <p class="text-xs text-gray-600 mt-1 font-medium">Pedagang Valuta Asing Berizin (KUPVA BB - Bank Indonesia)</p>
            <p class="text-xs text-gray-500">Jl. Kartini No.51, Tj. Karang Pusat, Kota Bandar Lampung | Telp: +62 852-6965-6868</p>
            <div class="mt-3 inline-block px-3 py-1 bg-gray-100 rounded-lg font-black text-xs uppercase tracking-wider border border-gray-300">
                BUKTI SERAH TERIMA PEMESANAN VALAS ONLINE
            </div>
        </div>

        {{-- Info Pesanan & Tanggal --}}
        <div class="grid grid-cols-2 gap-4 text-xs mb-6 pb-4 border-b border-gray-200">
            <div>
                <span class="text-gray-500 block">Nomor Pesanan:</span>
                <strong class="text-sm font-black text-gray-900">#{{ $order->id }}</strong>
                <span class="text-gray-500 block mt-2">Waktu Pemesanan:</span>
                <span class="font-semibold text-gray-800">{{ $order->created_at->format('d/m/Y H:i:s') }} WIB</span>
            </div>
            <div class="text-right">
                <span class="text-gray-500 block">Status Pengambilan:</span>
                <strong class="text-sm font-black {{ in_array($order->status, ['completed', 'sudah_diambil']) ? 'text-green-700' : 'text-amber-600' }}">
                    {{ in_array($order->status, ['completed', 'sudah_diambil']) ? 'SUDAH DISERAHKAN' : 'MENUNGGU PENGAMBILAN' }}
                </strong>
                <span class="text-gray-500 block mt-2">Waktu Serah Terima:</span>
                <span class="font-semibold text-gray-800">
                    {{ $order->picked_up_at ? $order->picked_up_at->format('d/m/Y H:i:s') . ' WIB' : 'Belum Diambil' }}
                </span>
            </div>
        </div>

        {{-- Identitas Nasabah --}}
        <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 text-xs mb-6 space-y-1.5">
            <h3 class="font-black text-gray-800 uppercase tracking-wider mb-2 border-b border-gray-200 pb-1">
                Identitas Pemesan (KTP)
            </h3>
            <div class="grid grid-cols-3 gap-2">
                <span class="text-gray-500">Nama Lengkap:</span>
                <strong class="col-span-2 text-gray-900">{{ $order->user->ktp_name ?? $order->user->name }}</strong>
            </div>
            <div class="grid grid-cols-3 gap-2">
                <span class="text-gray-500">NIK:</span>
                <strong class="col-span-2 font-mono text-gray-900">{{ $order->user->nik ?? '-' }}</strong>
            </div>
            <div class="grid grid-cols-3 gap-2">
                <span class="text-gray-500">Nomor Telepon:</span>
                <span class="col-span-2 font-semibold text-gray-900">{{ $order->user->phone ?? '-' }}</span>
            </div>
            <div class="grid grid-cols-3 gap-2">
                <span class="text-gray-500">Alamat KTP:</span>
                <span class="col-span-2 text-gray-800">
                    {{ $order->user->ktp_address ?? '-' }}, RT/RW {{ $order->user->rt_rw ?? '-' }},
                    {{ $order->user->kelurahan_desa ?? '-' }}, {{ $order->user->kecamatan ?? '-' }}
                </span>
            </div>
            <div class="grid grid-cols-3 gap-2">
                <span class="text-gray-500">Lokasi Ambil:</span>
                <span class="col-span-2 font-bold text-gray-900">{{ $order->pickup_location ?? 'Kantor Tanjung Karang' }}</span>
            </div>
        </div>

        {{-- Rincian Valuta --}}
        <div class="mb-6">
            <h3 class="font-black text-xs text-gray-800 uppercase tracking-wider mb-2">
                Daftar Valuta Asing Yang Dipesan
            </h3>
            <table class="w-full text-xs border border-gray-200">
                <thead class="bg-gray-100 text-gray-800 font-bold border-b border-gray-200">
                    <tr>
                        <th class="p-2 text-center w-10">No</th>
                        <th class="p-2 text-left">Jenis</th>
                        <th class="p-2 text-left">Mata Uang & Pecahan</th>
                        <th class="p-2 text-right">Jumlah (Valas)</th>
                        <th class="p-2 text-right">Kurs Referensi</th>
                        <th class="p-2 text-right">Subtotal (IDR)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 font-medium">
                    @forelse($order->items as $idx => $item)
                        <tr>
                            <td class="p-2 text-center text-gray-500">{{ $idx + 1 }}</td>
                            <td class="p-2 font-bold uppercase {{ $item->transaction_type === 'buy' ? 'text-green-700' : 'text-blue-700' }}">
                                {{ $item->transaction_type === 'buy' ? 'Beli' : 'Jual' }}
                            </td>
                            <td class="p-2">
                                <strong class="text-gray-900">{{ $item->currency }}</strong>
                                @if($item->pecahan)
                                    <span class="text-gray-500 text-[11px]">({{ $item->pecahan }})</span>
                                @endif
                            </td>
                            <td class="p-2 text-right font-bold text-gray-900">
                                {{ number_format($item->amount, 0, ',', '.') }}
                            </td>
                            <td class="p-2 text-right text-gray-600">
                                Rp {{ number_format($item->rate ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="p-2 text-right font-bold text-gray-900">
                                Rp {{ number_format($item->subtotal_idr ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="p-2 text-center text-gray-500">1</td>
                            <td class="p-2 font-bold uppercase">{{ $order->transaction_type }}</td>
                            <td class="p-2 font-bold text-gray-900">{{ $order->currency }}</td>
                            <td class="p-2 text-right font-bold text-gray-900">{{ number_format($order->amount, 0, ',', '.') }}</td>
                            <td class="p-2 text-right text-gray-600">-</td>
                            <td class="p-2 text-right font-bold text-gray-900">Rp {{ number_format($order->total_estimated_idr, 0, ',', '.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-gray-50 border-t-2 border-gray-300 font-black">
                    <tr>
                        <td colspan="5" class="p-2 text-right uppercase tracking-wider text-gray-700">Total Nilai Transaksi:</td>
                        <td class="p-2 text-right text-sm text-gray-900">
                            Rp {{ number_format($order->total_estimated_idr ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if(!empty($order->admin_notes))
            <div class="mb-6 p-3 bg-amber-50 rounded-lg border border-amber-200 text-xs">
                <strong class="text-amber-800">Catatan Staf / Verifikasi:</strong>
                <p class="text-amber-900 mt-0.5">{{ $order->admin_notes }}</p>
            </div>
        @endif

        {{-- Area Tanda Tangan --}}
        <div class="grid grid-cols-2 gap-8 text-xs pt-6 mt-8 border-t border-gray-200 text-center">
            <div>
                <p class="text-gray-500 mb-16">Penerima / Nasabah Yang Mengambil:</p>
                <div class="w-48 mx-auto border-b border-gray-800 pb-1 font-bold text-gray-900">
                    {{ $order->user->ktp_name ?? $order->user->name }}
                </div>
                <span class="text-[11px] text-gray-500 mt-1 block">NIK: {{ $order->user->nik ?? '-' }}</span>
            </div>

            <div>
                <p class="text-gray-500 mb-16">Petugas Kasir / Staf BSV:</p>
                <div class="w-48 mx-auto border-b border-gray-800 pb-1 font-bold text-gray-900">
                    {{ $order->confirmer->name ?? Auth::user()->name ?? 'Kasir / Staf' }}
                </div>
                <span class="text-[11px] text-gray-500 mt-1 block">PT Bina Sukses Valasindo</span>
            </div>
        </div>

    </div>

</body>
</html>
