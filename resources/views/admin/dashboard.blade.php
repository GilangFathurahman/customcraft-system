<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - CustomCraft</title>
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
                Admin Panel
            </span>
        </div>

        <div class="flex items-center gap-4 text-xs">
            <span class="font-semibold text-slate-600">{{ Auth::user()->nama }} ({{ ucfirst(Auth::user()->role) }})</span>
            <button type="button" onclick="openLogoutModal()" class="px-3 py-1.5 bg-stone-100 hover:bg-stone-200 text-slate-700 font-semibold rounded-lg transition">
                Logout
            </button>
        </div>
    </header>

    <main class="max-w-6xl mx-auto p-6 space-y-6">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Ringkasan Operasional Bengkel</h2>
            <p class="text-xs text-slate-500 mt-1">Pantau performa lini kerja manufaktur dan kelola penyesuaian kustom.</p>
        </div>

        <!-- Kartu Metrik KPI -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white border border-stone-200 rounded-2xl p-4 shadow-sm">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Masuk</span>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalPesanan }}</p>
            </div>
            <div class="bg-white border border-stone-200 rounded-2xl p-4 shadow-sm">
                <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider">Sedang Dikerjakan</span>
                <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $sedangProduksi }}</p>
            </div>
            <div class="bg-white border border-stone-200 rounded-2xl p-4 shadow-sm">
                <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider">Selesai Produksi</span>
                <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $pesananSelesai }}</p>
            </div>
            <div class="bg-white border border-stone-200 rounded-2xl p-4 shadow-sm">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Pendapatan</span>
                <p class="text-lg font-extrabold text-slate-900 mt-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
            </div>
        </div>

        @if(session('success'))
            <div class="p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="p-3 bg-rose-50 border border-rose-200 text-rose-800 text-xs rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        <!-- Tabel Pesanan -->
        <div class="bg-white border border-stone-200 rounded-2xl shadow-sm overflow-hidden">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-stone-100 border-b border-stone-200 text-slate-700 font-bold">
                    <tr>
                        <th class="p-3.5">Kode</th>
                        <th class="p-3.5">Pelanggan</th>
                        <th class="p-3.5">Nama Project</th>
                        <th class="p-3.5">Total Biaya</th>
                        <th class="p-3.5">Status</th>
                        <th class="p-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($pesanan as $item)
                        <tr class="hover:bg-stone-50 transition">
                            <td class="p-3.5 font-bold text-slate-800">{{ $item->kode_pesanan }}</td>
                            <td class="p-3.5">{{ $item->user->nama ?? '-' }}</td>
                            <td class="p-3.5 font-semibold text-slate-900">
                                {{ $item->nama_project }}
                                @if($item->catatan_revisi)
                                    <span class="block text-[10px] text-amber-700 font-normal mt-0.5">Ada revisi spesifikasi</span>
                                @endif
                            </td>
                            <td class="p-3.5">
                                {{ $item->total_biaya > 0 ? 'Rp ' . number_format($item->total_biaya, 0, ',', '.') : 'Belum Ditetapkan' }}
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
                                <div class="inline-flex items-center gap-1.5 flex-wrap justify-center">
                                    @if ($item->status_pesanan == 'selesai')
                                        <a href="{{ route('admin.jadwal.index') }}" class="px-3 py-1.5 bg-stone-100 hover:bg-stone-200 text-slate-700 rounded-xl font-semibold text-[11px] border border-stone-200 transition">
                                            Detail
                                        </a>
                                        <a href="{{ route('pesanan.invoice', $item->id_pesanan) }}" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-semibold text-[11px] shadow-sm transition">
                                            Invoice
                                        </a>
                                    @elseif ($item->status_pesanan == 'diajukan')
                                        <a href="{{ route('admin.pesanan.review', $item->id_pesanan) }}" class="px-3.5 py-1.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl font-semibold text-[11px] shadow-sm transition">
                                            Review & Tetapkan Biaya
                                        </a>
                                    @elseif ($item->status_pesanan == 'penawaran_harga')
                                        <span class="text-orange-600 text-[11px] font-semibold">Menunggu Respon User</span>
                                    @elseif ($item->status_pesanan == 'dikonfirmasi')
                                        <form method="POST" action="{{ route('admin.jadwal.generate', $item->id_pesanan) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-semibold text-[11px] shadow-sm transition">
                                                Mulai Produksi
                                            </button>
                                        </form>
                                    @elseif ($item->status_pesanan == 'dibatalkan')
                                        <span class="text-rose-400 text-[11px] font-medium">Batal</span>
                                    @else
                                        <a href="{{ route('admin.jadwal.index') }}" class="px-3 py-1.5 bg-stone-100 hover:bg-stone-200 text-slate-700 rounded-xl font-semibold text-[11px] border border-stone-200 transition">
                                            Pantau
                                        </a>
                                    @endif

                                    <!-- Tombol Penyesuaian Pesanan / Freeze Check -->
                                    @if($item->status_pesanan === 'dalam_produksi')
                                        @php
                                            $isFrozen = $item->jadwalProduksi
                                                ->whereIn('id_tahap', [3, 4])
                                                ->whereIn('status_pengerjaan', ['diproses', 'selesai'])
                                                ->isNotEmpty();
                                        @endphp

                                        @if($isFrozen)
                                            <span class="px-2.5 py-1 bg-stone-100 text-stone-400 font-semibold rounded-lg text-[11px] border border-stone-200 cursor-not-allowed" title="Terkunci: Pengerjaan sudah memasuki tahap finishing / QC">
                                                🔒 Freeze
                                            </span>
                                        @else
                                            <button type="button" onclick="openRevisiModal({{ $item->id_pesanan }}, {{ $item->total_biaya }}, '{{ $item->deadline_target }}', '{{ addslashes($item->catatan_revisi ?? '') }}')"
                                                class="px-2.5 py-1 bg-amber-50 hover:bg-amber-100 text-amber-700 font-semibold rounded-lg text-[11px] border border-amber-300 transition" title="Penyesuaian Biaya & Catatan">
                                                Revisi
                                            </button>
                                        @endif
                                    @endif

                                    <!-- Tombol Hapus Pesanan Permanen -->
                                    <form method="POST" action="{{ route('admin.pesanan.destroy', $item->id_pesanan) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesanan {{ $item->kode_pesanan }}? Seluruh antrean bengkel dan linimasa tracking customer juga akan terhapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2 py-1 bg-rose-50 hover:bg-rose-100 text-rose-600 font-semibold rounded-lg text-[11px] border border-rose-200 transition" title="Hapus Permanen">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">
                                Belum ada pesanan custom yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <!-- Modal Penyesuaian Biaya & Spesifikasi -->
    <div id="revisiModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-stone-200">
            <h3 class="text-base font-bold text-slate-900 mb-1">Penyesuaian Pesanan & Biaya</h3>
            <p class="text-xs text-slate-500 mb-4">Gunakan ini jika pelanggan meminta penambahan material atau perubahan spesifikasi di tengah jalan.</p>

            <form id="revisiForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="space-y-3 text-xs">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Total Biaya Akhir (Rp)</label>
                        <input type="number" id="modalTotalBiaya" name="total_biaya" required
                            class="w-full border border-stone-200 rounded-xl p-2.5 bg-stone-50 focus:bg-white focus:outline-none focus:ring-1 focus:ring-amber-500">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Target Deadline</label>
                        <input type="date" id="modalDeadline" name="deadline_target" required
                            class="w-full border border-stone-200 rounded-xl p-2.5 bg-stone-50 focus:bg-white focus:outline-none focus:ring-1 focus:ring-amber-500">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Catatan Addendum / Perubahan</label>
                        <textarea id="modalCatatan" name="catatan_revisi" rows="3" placeholder="Contoh: Penambahan stopkontak tanam dan laci (+Rp 500.000)"
                            class="w-full border border-stone-200 rounded-xl p-2.5 bg-stone-50 focus:bg-white focus:outline-none focus:ring-1 focus:ring-amber-500"></textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 mt-5">
                    <button type="button" onclick="closeRevisiModal()" class="px-4 py-2 bg-stone-100 hover:bg-stone-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-xl transition">
                        Simpan Penyesuaian
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Logout -->
    <div id="logoutModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-stone-200 text-center">
            <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-4 text-xl">⚠️</div>
            <h3 class="text-base font-bold text-slate-900">Konfirmasi Keluar</h3>
            <p class="text-xs text-slate-500 mt-1.5 mb-6">Apakah Anda yakin ingin keluar dari sistem CustomCraft?</p>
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

        function openRevisiModal(id, biaya, deadline, catatan) {
            document.getElementById('revisiForm').action = '/admin/pesanan/' + id + '/penyesuaian';
            document.getElementById('modalTotalBiaya').value = biaya;
            document.getElementById('modalDeadline').value = deadline;
            document.getElementById('modalCatatan').value = catatan;
            document.getElementById('revisiModal').classList.remove('hidden');
        }
        function closeRevisiModal() {
            document.getElementById('revisiModal').classList.add('hidden');
        }
    </script>
</body>
</html>