<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $pesanan->kode_pesanan }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Figtree', sans-serif; }
        
        /* Hilangkan elemen kontrol navigasi saat proses cetak/save PDF */
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background-color: #ffffff !important;
                padding: 0 !important;
            }
            .invoice-card {
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body class="bg-stone-100 text-slate-800 min-h-screen py-8 px-4">

    <!-- BAR NAVIGASI KONTROL (HANYA TAMPIL DI LAYAR, HILANG SAAT DI-PRINT / DI-SAVE PDF) -->
    <div class="max-w-3xl mx-auto mb-4 flex items-center justify-between no-print">
        <!-- Tombol Kembali Fleksibel (Admin atau Pelanggan) -->
        <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('pelanggan.dashboard') }}" 
           class="px-4 py-2 bg-white hover:bg-stone-200 text-slate-700 text-xs font-semibold rounded-xl border border-stone-200 shadow-sm transition flex items-center gap-1.5">
            <span>Kembali</span> 
        </a>

        <!-- Tombol Cetak / Simpan PDF -->
        <button type="button" onclick="window.print()" 
                class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow transition flex items-center gap-2">
            <span>🖨️</span> Cetak Invoice / Simpan PDF
        </button>
    </div>

    <!-- KARTU INVOICE RESMI -->
    <main class="invoice-card max-w-3xl mx-auto bg-white border border-stone-200 rounded-3xl p-8 sm:p-10 shadow-sm space-y-8">
        
        <!-- HEADER INVOICE & IDENTITAS WORKSHOP -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 border-b border-stone-100 pb-6">
            <div class="flex items-center gap-3.5">
                <img src="{{ asset('images/Logo CustomCraft.jpg') }}" alt="Logo CustomCraft" class="h-12 w-auto object-contain">
                <div>
                    <h1 class="text-lg font-black text-slate-900 tracking-tight">CustomCraft Workshop</h1>
                    <p class="text-xs text-slate-500">Penyedia Manufaktur Display & Furnitur Kustom</p>
                </div>
            </div>

            <div class="text-left sm:text-right">
                <span class="text-[11px] font-extrabold uppercase tracking-widest text-amber-600 block">INVOICE PEMESANAN</span>
                <p class="text-base font-black text-slate-900 mt-0.5">{{ $pesanan->kode_pesanan }}</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Tanggal: {{ \Carbon\Carbon::parse($pesanan->created_at)->format('d M Y') }}</p>
            </div>
        </div>

        <!-- INFORMASI PENAGIHAN & STATUS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs border-b border-stone-100 pb-6">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Ditagihkan Kepada:</span>
                <p class="font-extrabold text-slate-900 text-sm">{{ $pesanan->user->nama ?? '-' }}</p>
                <p class="text-slate-600 mt-0.5">{{ $pesanan->user->email ?? '-' }}</p>
                <p class="text-slate-600">{{ $pesanan->user->no_hp ?? '-' }}</p>
            </div>

            <div class="sm:text-right">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Status Pengerjaan:</span>
                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800">
                    {{ str_replace('_', ' ', $pesanan->status_pesanan) }}
                </span>
                <p class="text-slate-500 mt-2">Target Selesai: <span class="font-semibold text-slate-700">{{ $pesanan->deadline_target ? \Carbon\Carbon::parse($pesanan->deadline_target)->format('d M Y') : '-' }}</span></p>
            </div>
        </div>

        <!-- TABEL RINCIAN ITEM & SPESIFIKASI KUSTOM -->
        <div>
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-stone-200 text-slate-400 font-bold uppercase text-[10px]">
                        <th class="py-2.5">Deskripsi Pesanan Kustom</th>
                        <th class="py-2.5">Model Acuan</th>
                        <th class="py-2.5 text-right">Total Biaya</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    <tr>
                        <td class="py-4 pr-4">
                            <p class="font-extrabold text-slate-900 text-sm mb-1">{{ $pesanan->nama_project }}</p>
                            <p class="text-slate-600 leading-relaxed whitespace-pre-line text-[11px]">{{ $pesanan->deskripsi_custom }}</p>
                            
                            @if($pesanan->catatan_revisi)
                                <div class="mt-2 p-2.5 bg-amber-50 border border-amber-200 rounded-lg text-[10px] text-amber-800">
                                    <span class="font-bold">Addendum / Catatan Tambahan:</span>
                                    <p class="mt-0.5">{{ $pesanan->catatan_revisi }}</p>
                                </div>
                            @endif
                        </td>
                        <td class="py-4 align-top text-slate-600 font-medium">
                            {{ $pesanan->produk->nama_produk ?? 'Custom Desain Bebas' }}
                        </td>
                        <td class="py-4 align-top text-right font-black text-slate-900 text-sm whitespace-nowrap">
                            Rp {{ number_format($pesanan->total_biaya, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- TOTAL PENAGIHAN AKHIR -->
        <div class="pt-4 border-t border-stone-200 flex justify-end">
            <div class="w-full sm:w-64 space-y-2 text-right">
                <div class="flex justify-between items-center text-xs text-slate-600">
                    <span>Subtotal:</span>
                    <span class="font-bold text-slate-800">Rp {{ number_format($pesanan->total_biaya, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center text-xs text-slate-600">
                    <span>Pajak & Admin:</span>
                    <span class="font-bold text-slate-800">Rp 0</span>
                </div>
                <div class="flex justify-between items-center pt-2 border-t border-stone-200 text-sm font-black text-slate-900">
                    <span>Total Tagihan:</span>
                    <span class="text-amber-600 text-base">Rp {{ number_format($pesanan->total_biaya, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- FOOTER CATATAN & APRESIASI -->
        <div class="pt-8 border-t border-stone-100 text-center space-y-1">
            <p class="text-xs font-semibold text-slate-700">Terima kasih atas kepercayaan Anda memesan furnitur kustom di CustomCraft.</p>
            <p class="text-[11px] text-slate-400">Barang yang sudah selesai siap diambil atau dikirim sesuai konfirmasi.</p>
        </div>
    </main>

</body>
</html>