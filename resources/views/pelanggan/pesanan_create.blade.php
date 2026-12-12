<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inspirasi & Pengajuan Custom - CustomCraft</title>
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
        </div>
    </header>

    <main class="max-w-5xl mx-auto p-6 space-y-8">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Buat Pesanan Furnitur Kustom</h2>
                <p class="text-xs text-slate-500 mt-1">Pilih model referensi sebagai inspirasi awal, lalu tentukan dimensi, jenis material, dan fitur yang Anda inginkan.</p>
            </div>
        </div>

        @if($errors->any())
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 text-xs rounded-2xl">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('pelanggan.pesanan.store') }}" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <!-- 1. PILIH MODEL REFERENSI -->
            <div>
                <div class="flex items-center justify-between mb-3">
                    <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider">
                        1. Pilih Model Referensi
                    </label>
                    <span class="text-[11px] text-slate-400">*Pilih salah satu kartu untuk acuan model</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($produkAcuan as $produk)
                        <label class="group relative cursor-pointer block border-2 rounded-2xl p-4 bg-white transition shadow-sm hover:shadow-md border-stone-200 hover:border-amber-400 has-[:checked]:border-amber-500 has-[:checked]:ring-2 has-[:checked]:ring-amber-500/20">
                            <input type="radio" name="id_produk" value="{{ $produk->id_produk }}" class="sr-only" onchange="pilihProduk('{{ $produk->nama_produk }}')">
                            
                            <!-- Foto Produk -->
                            <div class="h-36 w-full bg-stone-100 rounded-xl overflow-hidden mb-3 relative flex items-center justify-center">
                                @if($produk->foto)
                                    <img src="{{ Str::startsWith($produk->foto, 'http') ? $produk->foto : asset('storage/' . $produk->foto) }}" 
                                        alt="{{ $produk->nama_produk }}" 
                                        class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                                @else
                                    <span class="text-4xl text-stone-300">🪑</span>
                                @endif
                                <div class="absolute top-2 right-2 hidden group-has-[:checked]:block bg-amber-500 text-white px-2 py-0.5 rounded-full text-[10px] font-bold leading-tight shadow">
                                    Dipilih ✓
                                </div>
                            </div>

                            <div class="space-y-1">
                                <h4 class="text-xs font-bold text-slate-900 group-hover:text-amber-800">{{ $produk->nama_produk }}</h4>
                                <p class="text-[11px] text-slate-500 line-clamp-2 leading-relaxed">Estimasi pengerjaan: {{ $produk->estimasi_hari ?? 7 }} hari kerja.</p>
                                <p class="text-[11px] font-extrabold text-amber-600 pt-1">
                                    {{ $produk->harga_dasar > 0 ? 'Mulai Rp ' . number_format($produk->harga_dasar, 0, ',', '.') : 'Harga Mengikuti Dimensi' }}
                                </p>
                            </div>
                        </label>
                    @endforeach

                    <!-- Opsi Desain Sendiri (100% Custom Bebas) -->
                    <label class="group relative cursor-pointer block border-2 border-dashed rounded-2xl p-4 bg-stone-50 hover:bg-white transition border-stone-300 hover:border-amber-400 has-[:checked]:border-amber-500 has-[:checked]:ring-2 has-[:checked]:ring-amber-500/20">
                        <input type="radio" name="id_produk" value="" class="sr-only" onchange="pilihProduk('Desain Sendiri')">
                        <div class="h-36 w-full rounded-xl flex flex-col items-center justify-center text-slate-400 mb-3 bg-stone-100/70 relative">
                            <span class="text-4xl mb-1">📐</span>
                            <span class="text-[11px] font-semibold text-slate-600">Model Kustom Bebas</span>
                            <div class="absolute top-2 right-2 hidden group-has-[:checked]:block bg-amber-500 text-white px-2 py-0.5 rounded-full text-[10px] font-bold leading-tight shadow">
                                Dipilih ✓
                            </div>
                        </div>
                        <div class="space-y-1">
                            <h4 class="text-xs font-bold text-slate-900">Desain Sendiri</h4>
                            <p class="text-[11px] text-slate-500">Mulai rancangan dari nol tanpa mengikuti acuan portofolio katalog.</p>
                            <p class="text-[11px] font-bold text-slate-400 pt-1">Penaksiran Biaya Sesuai Sketsa</p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- 2. SPESIFIKASI DETAIL KUSTOM -->
            <div class="bg-white border border-stone-200 rounded-3xl p-6 shadow-sm space-y-5">
                <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider border-b border-stone-100 pb-3">
                    2. Spesifikasi Detail Kustom
                </label>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Proyek / Item *</label>
                        <input type="text" id="nama_project" name="nama_project" required placeholder="Contoh: Kursi Santai Jati Teras Depan"
                            class="w-full border border-stone-200 rounded-xl p-3 text-xs bg-stone-50 focus:bg-white focus:outline-none focus:ring-1 focus:ring-amber-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Lampirkan Gambar Referensi / Sketsa (Opsional)</label>
                        <input type="file" name="file_desain" accept="image/*,application/pdf"
                            class="w-full border border-stone-200 rounded-xl p-2.5 text-xs bg-stone-50 focus:bg-white file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-stone-200 file:text-slate-700 hover:file:bg-stone-300">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Detail Ukuran, Material, dan Fitur Khusus *</label>
                    <textarea name="deskripsi_custom" rows="5" required placeholder="Tuliskan detail permintaan kustom Anda:
- Ukuran (Panjang x Lebar x Tinggi): contoh 120 x 60 x 85 cm
- Jenis Material: Kayu Jati / Besi Hollow / Multiplek lapis HPL
- Warna Finishing: Natural Doff / Walnut Glossy / Hitam Matte
- Fitur Tambahan: Busa dudukan empuk oscar, bantalan lepas-pasang, dll."
                        class="w-full border border-stone-200 rounded-xl p-3 text-xs bg-stone-50 focus:bg-white focus:outline-none focus:ring-1 focus:ring-amber-500 leading-relaxed"></textarea>
                    <span class="text-[11px] text-slate-400 mt-1 block">Tim estimator bengkel akan meninjau konstruksi dan mengirimkan penawaran harga.</span>
                </div>

                <div class="pt-4 border-t border-stone-100 flex items-center justify-between gap-3">
                    <a href="{{ route('pelanggan.dashboard') }}" class="px-5 py-2.5 bg-stone-100 hover:bg-stone-200 text-slate-700 text-xs font-semibold rounded-xl border border-stone-200 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-xl shadow-sm transition">
                        Kirim Pengajuan Pesanan Kustom 
                    </button>
                </div>
            </div>
        </form>
    </main>

    <script>
        function pilihProduk(namaProduk) {
            const inputProject = document.getElementById('nama_project');
            if (namaProduk !== 'Desain Sendiri') {
                inputProject.value = namaProduk + ' (Kustom)';
            } else {
                inputProject.value = '';
                inputProject.placeholder = 'Tuliskan nama pesanan kustom bebas Anda';
            }
        }
    </script>
</body>
</html>