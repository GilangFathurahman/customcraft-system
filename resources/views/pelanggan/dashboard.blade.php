<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan - CustomCraft</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>body { font-family: 'Figtree', sans-serif; }</style>
</head>
<body class="bg-stone-50 text-slate-800 min-h-screen">

    <header class="bg-white border-b border-stone-200 px-6 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/Logo CustomCraft.jpg') }}" alt="Logo CustomCraft" class="h-10 w-auto object-contain">
            <span class="text-[11px] font-bold text-slate-700 bg-stone-100 px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                Customer Portal
            </span>
        </div>

        <div class="flex items-center gap-4 text-xs">
            <span class="font-semibold text-slate-600">Hai, {{ Auth::user()->nama }}</span>
            <button type="button" onclick="openLogoutModal()" class="px-3 py-1.5 bg-stone-100 hover:bg-stone-200 text-slate-700 font-semibold rounded-lg transition">
                Logout
            </button>
        </div>
    </header>

    <main class="max-w-5xl mx-auto p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Riwayat & Tracking Pesanan Kustom</h2>
                <p class="text-xs text-slate-500 mt-1">Pantau status konfirmasi biaya dan linimasa produksi pesanan Anda secara berkala.</p>
            </div>
            <a href="{{ route('pelanggan.pesanan.create') }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-xl shadow-sm transition">
                + Buat Pesanan Baru
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-3 bg-rose-50 border border-rose-200 text-rose-800 text-xs rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white border border-stone-200 rounded-2xl shadow-sm overflow-hidden">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-stone-100 border-b border-stone-200 text-slate-700 font-bold">
                    <tr>
                        <th class="p-3.5">Kode Pesanan</th>
                        <th class="p-3.5">Nama Project</th>
                        <th class="p-3.5">Total Biaya</th>
                        <th class="p-3.5">Status</th>
                        <th class="p-3.5 text-center">Aksi / Tracking</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($pesanan as $item)
                        <tr class="hover:bg-stone-50 transition">
                            <td class="p-3.5 font-bold text-slate-800">{{ $item->kode_pesanan }}</td>
                            <td class="p-3.5 font-semibold text-slate-900">{{ $item->nama_project }}</td>
                            <td class="p-3.5">
                                {{ $item->total_biaya > 0 ? 'Rp ' . number_format($item->total_biaya, 0, ',', '.') : 'Menunggu Review Biaya' }}
                            </td>
                            <td class="p-3.5">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold 
                                    @if($item->status_pesanan == 'diajukan') bg-amber-100 text-amber-800
                                    @elseif($item->status_pesanan == 'penawaran_harga') bg-orange-100 text-orange-800
                                    @elseif($item->status_pesanan == 'dikonfirmasi') bg-blue-100 text-blue-800
                                    @elseif($item->status_pesanan == 'dalam_produksi') bg-purple-100 text-purple-800
                                    @elseif($item->status_pesanan == 'selesai') bg-emerald-100 text-emerald-800
                                    @elseif($item->status_pesanan == 'dibatalkan') bg-rose-100 text-rose-700
                                    @else bg-stone-100 text-slate-600 @endif">
                                    {{ strtoupper(str_replace('_', ' ', $item->status_pesanan)) }}
                                </span>
                            </td>
                            <td class="p-3.5 text-center">
                                @if($item->status_pesanan == 'penawaran_harga')
                                    <div class="inline-flex items-center gap-1.5 flex-wrap justify-center">
                                        <!-- 1. Tombol Setujui -->
                                        <form method="POST" action="{{ route('pelanggan.pesanan.setujui', $item->id_pesanan) }}" class="inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg text-[11px] transition shadow-sm">
                                                Setujui
                                            </button>
                                        </form>

                                        <!-- 2. Tombol Nego via WhatsApp -->
                                        @php
                                            $pesanWa = urlencode("Halo Admin CustomCraft, saya ingin konsultasi/penyesuaian spesifikasi untuk pesanan " . $item->kode_pesanan . " (" . $item->nama_project . ") penawaran Rp " . number_format($item->total_biaya, 0, ',', '.') . ". Apakah bisa disesuaikan dengan budget saya?");
                                        @endphp
                                        <a href="https://wa.me/6281234567890?text={{ $pesanWa }}" target="_blank"
                                            class="px-2.5 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold rounded-lg text-[11px] border border-emerald-300 transition flex items-center gap-1">
                                            <span>💬</span> Nego WA
                                        </a>

                                        <!-- 3. Tombol Batalkan -->
                                        <form method="POST" action="{{ route('pelanggan.pesanan.batalkan', $item->id_pesanan) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-600 font-semibold rounded-lg text-[11px] border border-rose-200 transition">
                                                Batalkan
                                            </button>
                                        </form>
                                    </div>
                                @elseif($item->status_pesanan == 'selesai')
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('pelanggan.pesanan.tracking', $item->id_pesanan) }}" class="px-3 py-1.5 bg-stone-100 hover:bg-stone-200 text-slate-700 font-semibold rounded-xl border border-stone-200 transition">
                                            Lacak Progres
                                        </a>
                                        <a href="{{ route('pesanan.invoice', $item->id_pesanan) }}" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl transition shadow-sm">
                                            Cetak Invoice
                                        </a>
                                    </div>
                                @elseif(in_array($item->status_pesanan, ['dalam_produksi', 'dikonfirmasi']))
                                    <a href="{{ route('pelanggan.pesanan.tracking', $item->id_pesanan) }}" class="px-3.5 py-1.5 bg-stone-100 hover:bg-stone-200 text-slate-700 font-semibold rounded-xl border border-stone-200 transition">
                                        Lacak Progres
                                    </a>
                                @elseif($item->status_pesanan == 'dibatalkan')
                                    <span class="text-rose-400 text-[11px] font-medium">Pesanan Dibatalkan</span>
                                @else
                                    <span class="text-stone-400 text-[11px] font-medium">Dalam Review</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-400">
                                Anda belum memiliki pesanan custom aktif. Klik tombol "+ Buat Pesanan Baru" untuk mulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <!-- Modal Pop-up Konfirmasi Logout -->
    <div id="logoutModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-stone-200 text-center">
            <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-4 text-xl">
                ⚠️
            </div>
            <h3 class="text-base font-bold text-slate-900">Konfirmasi Keluar</h3>
            <p class="text-xs text-slate-500 mt-1.5 mb-6">Apakah Anda yakin ingin keluar dari akun ini?</p>
            <div class="flex items-center justify-center gap-3">
                <button type="button" onclick="closeLogoutModal()" class="px-4 py-2 bg-stone-100 hover:bg-stone-200 text-slate-700 text-xs font-semibold rounded-xl w-1/2 transition">
                    Batal
                </button>
                <form method="POST" action="{{ route('logout') }}" class="w-1/2">
                    @csrf
                    <button type="submit" class="w-full px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl transition">
                        Ya, Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openLogoutModal() { document.getElementById('logoutModal').classList.remove('hidden'); }
        function closeLogoutModal() { document.getElementById('logoutModal').classList.add('hidden'); }
    </script>
</body>
</html>