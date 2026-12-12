<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PesananCustom;
use App\Models\ProdukAcuan;
use App\Models\TahapanProduksi;
use App\Models\JadwalProduksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PesananCustomController extends Controller
{
    // Dashboard Admin: melihat semua pesanan masuk + data KPI metrik
    public function indexAdmin()
    {
        $pesanan = PesananCustom::with(['user', 'produk', 'jadwalProduksi.tahap'])->latest()->get();

        $totalPesanan    = $pesanan->count();
        $sedangProduksi  = $pesanan->where('status_pesanan', 'dalam_produksi')->count();
        $pesananSelesai  = $pesanan->where('status_pesanan', 'selesai')->count();
        $totalPendapatan = $pesanan->where('status_pesanan', 'selesai')->sum('total_biaya');

        return view('admin.dashboard', compact('pesanan', 'totalPesanan', 'sedangProduksi', 'pesananSelesai', 'totalPendapatan'));
    }

    // Dashboard Pelanggan: melihat riwayat pesanan milik sendiri
    public function indexPelanggan()
    {
        $pesanan = PesananCustom::where('id_user', Auth::user()->id_user)
            ->with(['produk', 'jadwalProduksi.tahap'])
            ->latest()
            ->get();
        return view('pelanggan.dashboard', compact('pesanan'));
    }

    // Halaman Form Pesanan Baru untuk Pelanggan
    public function create()
    {
        $produkAcuan = ProdukAcuan::all();
        return view('pelanggan.pesanan_create', compact('produkAcuan'));
    }

    // Simpan Pengajuan Pesanan Custom
    public function store(Request $request)
    {
        $request->validate([
            'nama_project'     => 'required|string|max:150',
            'deskripsi_custom' => 'required|string',
            'file_desain'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $filePath = null;
        if ($request->hasFile('file_desain')) {
            $filePath = $request->file('file_desain')->store('desain_custom', 'public');
        }

        $kode = 'ORD-' . strtoupper(uniqid());

        PesananCustom::create([
            'kode_pesanan'     => $kode,
            'id_user'          => Auth::user()->id_user,
            'id_produk'        => $request->id_produk,
            'nama_project'     => $request->nama_project,
            'deskripsi_custom' => $request->deskripsi_custom,
            'file_desain'      => $filePath,
            'total_biaya'      => 0,
            'status_pesanan'   => 'diajukan',
        ]);

        return redirect()->route('pelanggan.dashboard')->with('success', 'Pesanan custom berhasil diajukan!');
    }

    // Admin Meninjau & Mengisi Harga serta Deadline
    public function review($id)
    {
        $pesanan = PesananCustom::with(['user', 'produk'])->findOrFail($id);
        return view('admin.pesanan_review', compact('pesanan'));
    }

    // Admin Mengisi Penawaran Biaya Awal & Target Deadline
    public function konfirmasiPesanan(Request $request, $id)
    {
        $request->validate([
            'total_biaya'     => 'required|numeric|min:1000',
            'deadline_target' => 'required|date|after:today',
        ]);

        $pesanan = PesananCustom::findOrFail($id);
        $pesanan->update([
            'total_biaya'     => $request->total_biaya,
            'deadline_target' => $request->deadline_target,
            'status_pesanan'  => 'penawaran_harga',
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Estimasi penawaran harga & deadline berhasil dikirim ke pelanggan.');
    }

    // Customer Menyetujui Penawaran Biaya
    public function setujuiPenawaran($id)
    {
        $pesanan = PesananCustom::where('id_user', Auth::user()->id_user)->findOrFail($id);

        if ($pesanan->status_pesanan !== 'penawaran_harga') {
            return back()->with('error', 'Status pesanan tidak valid untuk disetujui.');
        }

        $pesanan->update(['status_pesanan' => 'dikonfirmasi']);

        return redirect()->route('pelanggan.dashboard')->with('success', 'Penawaran harga disetujui! Pesanan Anda menunggu antrean produksi bengkel.');
    }

    // Customer Membatalkan Pesanan
    public function batalkanPesanan($id)
    {
        $pesanan = PesananCustom::where('id_user', Auth::user()->id_user)->findOrFail($id);

        if (!in_array($pesanan->status_pesanan, ['diajukan', 'penawaran_harga'])) {
            return back()->with('error', 'Pesanan yang telah masuk produksi tidak dapat dibatalkan.');
        }

        $pesanan->update(['status_pesanan' => 'dibatalkan']);

        return redirect()->route('pelanggan.dashboard')->with('success', 'Pesanan berhasil dibatalkan.');
    }

    // Admin Menyesuaikan Pesanan di Tengah Jalan (Change Order / Addendum)
    public function penyesuaianPesanan(Request $request, $id)
    {
        $request->validate([
            'total_biaya'     => 'required|numeric|min:0',
            'deadline_target' => 'required|date',
            'catatan_revisi'  => 'nullable|string',
        ]);

        $pesanan = PesananCustom::with('jadwalProduksi')->findOrFail($id);

        // Aturan Freeze: Cek apakah tahapan finishing (tahap 3) atau QC (tahap 4) sudah diproses/selesai
        $tahapTerkunci = $pesanan->jadwalProduksi
            ->whereIn('id_tahap', [3, 4])
            ->whereIn('status_pengerjaan', ['diproses', 'selesai'])
            ->isNotEmpty();

        if ($tahapTerkunci) {
            return redirect()->back()->with('error', 'Revisi spesifikasi terkunci (Frozen)! Pesanan sudah memasuki tahap finishing/QC akhir dan tidak dapat diubah kembali.');
        }

        $pesanan->update([
            'total_biaya'     => $request->total_biaya,
            'deadline_target' => $request->deadline_target,
            'catatan_revisi'  => $request->catatan_revisi,
        ]);

        return redirect()->back()->with('success', 'Penyesuaian spesifikasi & biaya pesanan berhasil disimpan.');
    }

    // Admin Menghapus Pesanan Beserta Seluruh Data Jadwal & Foto Fisik Terkait
    public function destroy($id)
    {
        $pesanan = PesananCustom::with('jadwalProduksi')->findOrFail($id);

        // Hapus file sketsa desain customer jika ada di storage
        if ($pesanan->file_desain && Storage::disk('public')->exists($pesanan->file_desain)) {
            Storage::disk('public')->delete($pesanan->file_desain);
        }

        // Hapus foto bukti progres bengkel jika ada di storage
        foreach ($pesanan->jadwalProduksi as $jadwal) {
            if ($jadwal->foto_progres && Storage::disk('public')->exists($jadwal->foto_progres)) {
                Storage::disk('public')->delete($jadwal->foto_progres);
            }
        }

        // Hapus data relasi jadwal pengerjaan bengkel
        $pesanan->jadwalProduksi()->delete();

        // Hapus data pesanan utama
        $pesanan->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Data pesanan dan linimasa bengkel berhasil dihapus secara permanen.');
    }

    // Tracking Linimasa Produksi untuk Pelanggan
    public function trackingPelanggan($id)
    {
        $pesanan = PesananCustom::with(['user', 'produk'])->findOrFail($id);

        if (Auth::user()->role === 'pelanggan' && $pesanan->id_user !== Auth::user()->id_user) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat pesanan ini.');
        }

        $jadwal = JadwalProduksi::with('tahap')
            ->where('id_pesanan', $id)
            ->orderBy('id_jadwal', 'asc')
            ->get();

        return view('pelanggan.pesanan_tracking', compact('pesanan', 'jadwal'));
    }

    // Cetak Invoice / Ringkasan Tagihan
    public function cetakInvoice($id)
    {
        $pesanan = PesananCustom::with(['user', 'produk', 'jadwalProduksi.tahap'])->findOrFail($id);

        if (Auth::user()->role === 'pelanggan' && $pesanan->id_user !== Auth::user()->id_user) {
            abort(403, 'Akses tidak diizinkan.');
        }

        return view('pesanan_invoice', compact('pesanan'));
    }
}