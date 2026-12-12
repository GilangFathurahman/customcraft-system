<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Work Order Bengkel - CustomCraft</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>body { font-family: 'Figtree', sans-serif; }</style>
</head>
<body class="bg-stone-50 text-slate-800 min-h-screen">

    <header class="bg-white border-b border-stone-200 px-6 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/Logo CustomCraft.jpg') }}" alt="Logo CustomCraft" class="h-10 w-auto object-contain">
            <span class="text-[11px] font-bold text-amber-800 bg-amber-100 px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                Lini Bengkel Produksi
            </span>
        </div>

        <div class="flex items-center gap-4 text-xs">
            <span class="font-semibold text-slate-600">{{ Auth::user()->nama }} ({{ ucfirst(Auth::user()->role) }})</span>
            <button type="button" onclick="openLogoutModal()" class="px-3 py-1.5 bg-stone-100 hover:bg-stone-200 text-slate-700 font-semibold rounded-lg transition">
                Logout
            </button>
        </div>
    </header>

    <main class="max-w-5xl mx-auto p-6 space-y-8">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Work Order & Eksekusi Pengerjaan</h2>
                <p class="text-xs text-slate-500 mt-1">Daftar pesanan aktif di lantai bengkel. Update status tiap tahapan dan lampirkan bukti foto fisik.</p>
            </div>
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 bg-stone-100 hover:bg-stone-200 text-slate-700 text-xs font-semibold rounded-xl border border-stone-200 transition">
                    Kembali ke Dashboard
                </a>
            @endif
        </div>

        @if(session('success'))
            <div class="p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        <!-- DAFTAR PESANAN AKTIF (DALAM PRODUKSI) -->
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse"></span>
                    Antrean Produksi Aktif ({{ $pesananAktif->count() }})
                </h3>
            </div>

            @forelse ($pesananAktif as $pesanan)
                <div class="bg-white border border-stone-200 rounded-3xl p-6 shadow-sm space-y-4">
                    <!-- HEADER KARTU PROYEK -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-stone-100 pb-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-black text-amber-800 tracking-wider bg-amber-50 px-2 py-0.5 rounded-md border border-amber-200">
                                    {{ $pesanan->kode_pesanan }}
                                </span>
                                <span class="text-xs font-bold text-slate-800">• Pemesan: {{ $pesanan->user->nama ?? '-' }}</span>
                            </div>
                            <h4 class="text-base font-extrabold text-slate-900 mt-1">{{ $pesanan->nama_project }}</h4>
                            <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $pesanan->deskripsi_custom }}</p>
                        </div>
                        <div class="text-left sm:text-right">
                            <span class="text-[10px] uppercase font-bold text-slate-400 block">Target Deadline Final</span>
                            <span class="text-xs font-extrabold text-rose-600 bg-rose-50 px-2.5 py-1 rounded-lg border border-rose-100 inline-block mt-0.5">
                                📅 {{ $pesanan->deadline_target ? \Carbon\Carbon::parse($pesanan->deadline_target)->format('d M Y') : '-' }}
                            </span>
                        </div>
                    </div>

                    <!-- TABEL 4 SUBTAHAP KERJA PESANAN INI -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="text-slate-400 font-bold border-b border-stone-100 text-[11px]">
                                <tr>
                                    <th class="py-2">Tahapan Kerja</th>
                                    <th class="py-2">Target Tahap</th>
                                    <th class="py-2">Status Saat Ini</th>
                                    <th class="py-2 text-right">Update Status & Bukti Foto</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-50">
                                @foreach ($pesanan->jadwalProduksi as $idx => $item)
                                    <tr class="hover:bg-stone-50/60 transition">
                                        <td class="py-3 font-semibold text-slate-800">
                                            Tahap {{ $idx + 1 }}: <span class="text-slate-900">{{ $item->tahap->nama_tahap }}</span>
                                            @if($item->foto_progres)
                                                <a href="{{ asset('storage/' . $item->foto_progres) }}" target="_blank" class="block text-[10px] text-emerald-600 hover:underline font-bold mt-0.5">
                                                    ✓ Lihat Foto Terunggah
                                                </a>
                                            @endif
                                        </td>
                                        <td class="py-3 text-slate-600 font-medium">
                                            {{ $item->tgl_target_selesai ? \Carbon\Carbon::parse($item->tgl_target_selesai)->format('d M Y') : '-' }}
                                        </td>
                                        <td class="py-3">
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                                                @if($item->status_pengerjaan == 'menunggu') bg-stone-100 text-stone-600
                                                @elseif($item->status_pengerjaan == 'diproses') bg-amber-100 text-amber-800
                                                @elseif($item->status_pengerjaan == 'selesai') bg-emerald-100 text-emerald-800 @endif">
                                                {{ $item->status_pengerjaan }}
                                            </span>
                                        </td>
                                        <td class="py-3 text-right">
                                            <form method="POST" action="{{ route('admin.jadwal.update', $item->id_jadwal) }}" enctype="multipart/form-data" class="inline-flex items-center gap-2">
                                                @csrf
                                                @method('PUT')

                                                <!-- Upload Foto -->
                                                <label class="cursor-pointer px-2.5 py-1.5 bg-stone-100 hover:bg-stone-200 rounded-xl text-[11px] text-slate-600 border border-stone-200 transition font-semibold" title="Unggah Bukti Lapangan">
                                                    📷 <span id="label-foto-{{ $item->id_jadwal }}">Foto</span>
                                                    <input type="file" name="foto_progres" accept="image/*" class="hidden" 
                                                           onchange="document.getElementById('label-foto-{{ $item->id_jadwal }}').innerText = '✓ Dipilih'; this.parentElement.classList.add('bg-emerald-100', 'text-emerald-800', 'border-emerald-300');">
                                                </label>

                                                <!-- Select Status -->
                                                <select name="status_pengerjaan" class="border border-stone-200 rounded-xl px-2.5 py-1.5 text-[11px] bg-white font-medium focus:ring-1 focus:ring-amber-500 focus:outline-none">
                                                    <option value="menunggu" @selected($item->status_pengerjaan == 'menunggu')>Menunggu</option>
                                                    <option value="diproses" @selected($item->status_pengerjaan == 'diproses')>Diproses</option>
                                                    <option value="selesai" @selected($item->status_pengerjaan == 'selesai')>Selesai</option>
                                                </select>

                                                <button type="submit" class="px-3.5 py-1.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl font-bold text-[11px] transition shadow-sm">
                                                    Simpan
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center bg-white rounded-3xl border border-stone-200 text-slate-400 text-xs">
                    Tidak ada pesanan yang sedang aktif di lini produksi saat ini.
                </div>
            @endforelse
        </div>

        <!-- RIWAYAT PESANAN SELESAI (ARSIP KERJA BENGKEL) -->
        @if($pesananSelesai->isNotEmpty())
            <div class="pt-6 border-t border-stone-200 space-y-3">
                <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                    Arsip Pekerjaan Selesai (5 Terakhir)
                </h3>
                <div class="bg-white border border-stone-200 rounded-2xl overflow-hidden shadow-sm">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-stone-100 border-b border-stone-200 text-slate-700 font-bold">
                            <tr>
                                <th class="p-3">Kode</th>
                                <th class="p-3">Pelanggan</th>
                                <th class="p-3">Nama Project</th>
                                <th class="p-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @foreach ($pesananSelesai as $selesai)
                                <tr class="hover:bg-stone-50 transition">
                                    <td class="p-3 font-bold text-slate-800">{{ $selesai->kode_pesanan }}</td>
                                    <td class="p-3">{{ $selesai->user->nama ?? '-' }}</td>
                                    <td class="p-3 font-semibold text-slate-900">{{ $selesai->nama_project }}</td>
                                    <td class="p-3">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 uppercase">
                                            SELESAI PRODUKSI
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </main>

    <!-- Modal Konfirmasi Logout -->
    <div id="logoutModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-stone-200 text-center">
            <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-4 text-xl">⚠️</div>
            <h3 class="text-base font-bold text-slate-900">Konfirmasi Keluar</h3>
            <p class="text-xs text-slate-500 mt-1.5 mb-6">Apakah Anda yakin ingin keluar?</p>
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