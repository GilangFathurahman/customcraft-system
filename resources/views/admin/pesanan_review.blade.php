<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review & Tetapkan Biaya - CustomCraft</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>body { font-family: 'Figtree', sans-serif; }</style>
</head>
<body class="bg-stone-50 text-slate-800 min-h-screen">

    <!-- Header Navbar -->
    <header class="bg-white border-b border-stone-200 px-6 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/Logo CustomCraft.jpg') }}" alt="Logo CustomCraft" class="h-10 w-auto object-contain">
            <span class="text-[11px] font-bold text-amber-800 bg-amber-100 px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                Admin Panel
            </span>
        </div>

        <div class="flex items-center gap-4 text-xs">
            <span class="font-semibold text-slate-600">{{ Auth::user()->nama }} ({{ ucfirst(Auth::user()->role) }})</span>
            <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 bg-stone-100 hover:bg-stone-200 text-slate-700 font-semibold rounded-lg transition">
                &larr; Kembali ke Antrean
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto p-6">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-900">Review & Penetapan Biaya Pesanan</h2>
            <p class="text-xs text-slate-500 mt-1">Periksa detail spesifikasi pelanggan, tinjau sketsa teknis, dan tentukan penawaran harga pengerjaan.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-2xl">
                <p class="font-bold mb-1">Perhatian:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Kolom Detail Permintaan Pelanggan (2 Kolom) -->
            <div class="md:col-span-2 space-y-6">
                <div class="bg-white border border-stone-200 rounded-3xl p-6 shadow-sm space-y-4 text-xs">
                    <div class="flex items-center justify-between border-b border-stone-100 pb-4">
                        <div>
                            <span class="text-[10px] font-bold text-amber-700 uppercase tracking-wider">Kode Pesanan</span>
                            <h3 class="text-base font-extrabold text-slate-900">{{ $pesanan->kode_pesanan }}</h3>
                        </div>
                        <span class="px-3 py-1 bg-amber-100 text-amber-800 rounded-full font-bold text-[10px] uppercase">
                            {{ $pesanan->status_pesanan }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-slate-400 font-medium">Pemesan</p>
                            <p class="font-bold text-slate-800">{{ $pesanan->user->nama ?? '-' }}</p>
                            <p class="text-slate-500">{{ $pesanan->user->email ?? '-' }}</p>
                            <p class="text-slate-500">{{ $pesanan->user->no_hp ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-slate-400 font-medium">Acuan Model Dasar</p>
                            <p class="font-bold text-slate-800">{{ $pesanan->produk->nama_produk ?? 'Custom Khusus (Non-Katalog)' }}</p>
                            <p class="text-slate-500">Estimasi Dasar: Rp {{ number_format($pesanan->produk->harga_dasar ?? 0, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div>
                        <p class="text-slate-400 font-medium mb-1">Nama Project</p>
                        <p class="font-semibold text-slate-900 text-sm bg-stone-50 p-3 rounded-xl border border-stone-100">
                            {{ $pesanan->nama_project }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-400 font-medium mb-1">Deskripsi Spesifikasi Teknis Kustom</p>
                        <div class="bg-stone-50 p-4 rounded-xl border border-stone-100 text-slate-700 whitespace-pre-line leading-relaxed">
                            {{ $pesanan->deskripsi_custom }}
                        </div>
                    </div>

                    <!-- Lampiran Desain -->
                    <div>
                        <p class="text-slate-400 font-medium mb-2">Berkas Desain / Sketsa Lampiran</p>
                        @if ($pesanan->file_desain)
                            @php
                                $ext = pathinfo($pesanan->file_desain, PATHINFO_EXTENSION);
                            @endphp
                            @if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                                <div class="rounded-2xl border border-stone-200 overflow-hidden bg-stone-100 max-w-sm">
                                    <img src="{{ asset('storage/' . $pesanan->file_desain) }}" alt="Desain Custom" class="w-full h-auto object-cover">
                                </div>
                            @else
                                <a href="{{ asset('storage/' . $pesanan->file_desain) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 bg-stone-100 hover:bg-stone-200 text-slate-800 font-bold rounded-xl transition">
                                    📄 Buka Dokumen Sketsa (.{{ strtoupper($ext) }})
                                </a>
                            @endif
                        @else
                            <p class="text-slate-400 italic">Tidak ada berkas desain terlampir.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Kolom Form Penetapan Harga & Deadline (1 Kolom) -->
            <div class="space-y-6">
                <div class="bg-white border border-stone-200 rounded-3xl p-6 shadow-sm text-xs">
                    <h3 class="font-bold text-slate-900 text-sm mb-1">Penetapan Biaya & Target</h3>
                    <p class="text-slate-500 mb-5">Tentukan biaya kalkulasi akhir dan batas waktu penyelesaian bengkel.</p>

                    <form method="POST" action="{{ route('admin.pesanan.konfirmasi', $pesanan->id_pesanan) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1.5">Total Biaya Final (Rp)</label>
                            <!-- KODE BARU -->
                            <input type="number" name="total_biaya" value="{{ old('total_biaya', $pesanan->total_biaya > 0 ? $pesanan->total_biaya : ($pesanan->produk->harga_dasar ?? 0)) }}" required min="0" step="1000"
                                class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none text-slate-900 font-bold">
                            <p class="text-[10px] text-slate-400 mt-1">Masukkan nominal tanpa titik/koma.</p>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1.5">Target Selesai (Deadline)</label>
                            <input type="date" name="deadline_target" value="{{ old('deadline_target', $pesanan->deadline_target) }}" required
                                class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl focus:ring-2 focus:ring-amber-500 focus:outline-none text-slate-900 font-semibold">
                        </div>

                        <button type="submit" class="w-full py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl shadow-sm transition mt-3">
                            Konfirmasi Pesanan
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </main>

</body>
</html>