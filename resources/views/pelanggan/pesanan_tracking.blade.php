<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Produksi - CustomCraft</title>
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
            <span class="text-[11px] font-bold text-slate-700 bg-stone-100 px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                Customer Portal
            </span>
        </div>

        <div class="flex items-center gap-4 text-xs">
            <span class="font-semibold text-slate-600">Hai, {{ Auth::user()->nama }}</span>
            <a href="{{ route('pelanggan.dashboard') }}" class="px-3.5 py-1.5 bg-stone-100 hover:bg-stone-200 text-slate-700 font-semibold rounded-xl border border-stone-200 transition">
                Kembali
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-6 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Tracking Linimasa Produksi</h2>
                <p class="text-xs text-slate-500 mt-1">Pantau progres pengerjaan pesanan kustom secara transparan dan bukti fisik dari bengkel.</p>
            </div>
            <a href="{{ route('pelanggan.dashboard') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 transition">
                Lihat Semua Pesanan
            </a>
        </div>

        <!-- Kartu Ringkasan Pesanan -->
        <div class="bg-white border border-stone-200 rounded-3xl p-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-stone-100 pb-4">
                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Kode Pesanan</span>
                    <h3 class="text-lg font-black text-slate-900 mt-0.5">{{ $pesanan->kode_pesanan }}</h3>
                    <p class="text-xs font-semibold text-slate-600 mt-1">{{ $pesanan->nama_project }}</p>
                </div>
                <div class="text-left sm:text-right">
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase
                        @if($pesanan->status_pesanan == 'dalam_produksi') bg-purple-100 text-purple-800
                        @elseif($pesanan->status_pesanan == 'selesai') bg-emerald-100 text-emerald-800
                        @else bg-amber-100 text-amber-800 @endif">
                        {{ str_replace('_', ' ', $pesanan->status_pesanan) }}
                    </span>
                    <p class="text-base font-extrabold text-slate-900 mt-2">Rp {{ number_format($pesanan->total_biaya, 0, ',', '.') }}</p>
                    <p class="text-[11px] text-slate-400 font-medium">Target Deadline: {{ $pesanan->deadline_target ? \Carbon\Carbon::parse($pesanan->deadline_target)->format('Y-m-d') : '-' }}</p>
                </div>
            </div>

            <!-- Catatan Addendum / Revisi (Jika Ada) -->
            @if($pesanan->catatan_revisi)
                <div class="mt-4 p-3 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-800">
                    <span class="font-bold block mb-0.5">Catatan Perubahan / Addendum Spesifikasi:</span>
                    {{ $pesanan->catatan_revisi }}
                </div>
            @endif

            <!-- LINIMASA 4 TAHAPAN & FOTO FISIK -->
            <div class="mt-8">
                <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-6">Linimasa Pengerjaan Bengkel</h4>

                <div class="space-y-6 relative border-l-2 border-stone-200 ml-4 pl-6">
                    @forelse ($jadwal as $idx => $item)
                        <div class="relative group">
                            <!-- Bullet Marker -->
                            <div class="absolute -left-[31px] top-1 w-4 h-4 rounded-full border-2 bg-white
                                @if($item->status_pengerjaan == 'selesai') border-emerald-500 bg-emerald-500
                                @elseif($item->status_pengerjaan == 'diproses') border-amber-500 bg-amber-400 animate-pulse
                                @else border-stone-300 @endif">
                            </div>

                            <div class="bg-stone-50/70 border border-stone-200 rounded-2xl p-4 transition hover:bg-white hover:shadow-sm">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-[11px] font-bold text-slate-500">Tahap {{ $idx + 1 }}</span>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                                @if($item->status_pengerjaan == 'selesai') bg-emerald-100 text-emerald-800
                                                @elseif($item->status_pengerjaan == 'diproses') bg-amber-100 text-amber-800
                                                @else bg-stone-200 text-stone-600 @endif">
                                                {{ $item->status_pengerjaan }}
                                            </span>
                                        </div>
                                        <h5 class="text-sm font-bold text-slate-900 mt-1">{{ $item->tahap->nama_tahap }}</h5>
                                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $item->tahap->deskripsi ?? 'Proses standar pengerjaan bengkel CustomCraft.' }}</p>
                                    </div>
                                    <div class="text-left sm:text-right text-[11px] text-slate-400">
                                        Target: {{ $item->tgl_target_selesai ? \Carbon\Carbon::parse($item->tgl_target_selesai)->format('Y-m-d') : '-' }}
                                    </div>
                                </div>

                                <!-- TAMPILAN FOTO BUKTI LAPANGAN -->
                                @if($item->foto_progres)
                                    <div class="mt-4 pt-3 border-t border-stone-200/60">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block mb-2">📸 Bukti Fisik Lapangan:</span>
                                        <a href="{{ asset('storage/' . $item->foto_progres) }}" target="_blank" class="inline-block group/img">
                                            <img src="{{ asset('storage/' . $item->foto_progres) }}" 
                                                 alt="Foto Progres {{ $item->tahap->nama_tahap }}" 
                                                 class="h-28 w-44 object-cover rounded-xl border border-stone-200 shadow-sm group-hover/img:scale-105 transition duration-200">
                                            <span class="block text-[10px] text-amber-700 font-semibold mt-1">Klik untuk memperbesar</span>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Jadwal belum digenerate oleh admin.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

</body>
</html>