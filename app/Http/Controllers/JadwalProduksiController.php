<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PesananCustom;
use App\Models\TahapanProduksi;
use App\Models\JadwalProduksi;
use Carbon\Carbon;

class JadwalProduksiController extends Controller
{
    public function index()
    {
        // Ambil pesanan yang sedang berjalan di bengkel (aktif)
        $pesananAktif = PesananCustom::with(['user', 'jadwalProduksi.tahap'])
            ->where('status_pesanan', 'dalam_produksi')
            ->latest()
            ->get();

        // Ambil pesanan yang sudah selesai untuk arsip bengkel
        $pesananSelesai = PesananCustom::with(['user', 'jadwalProduksi.tahap'])
            ->where('status_pesanan', 'selesai')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.jadwal_index', compact('pesananAktif', 'pesananSelesai'));
    }

    public function generateJadwal($id_pesanan)
    {
        $pesanan = PesananCustom::findOrFail($id_pesanan);
        $tahapan = TahapanProduksi::orderBy('urutan', 'asc')->get();

        if ($tahapan->isEmpty()) {
            return back()->with('error', 'Master tahapan produksi belum disetel.');
        }

        JadwalProduksi::where('id_pesanan', $pesanan->id_pesanan)->delete();

        $tglMulai = Carbon::now();
        $tglDeadline = $pesanan->deadline_target ? Carbon::parse($pesanan->deadline_target) : $tglMulai->copy()->addDays(14);
        
        $totalHari = max(1, $tglMulai->diffInDays($tglDeadline));
        $intervalHari = max(1, floor($totalHari / $tahapan->count()));

        $berjalan = $tglMulai->copy();
        foreach ($tahapan as $index => $tahap) {
            if ($index === $tahapan->count() - 1) {
                $targetSelesai = $tglDeadline->toDateString();
            } else {
                $berjalan->addDays($intervalHari);
                $targetSelesai = $berjalan->toDateString();
            }

            JadwalProduksi::create([
                'id_pesanan'        => $pesanan->id_pesanan,
                'id_tahap'          => $tahap->id_tahap,
                'tgl_target_selesai'=> $targetSelesai,
                'status_pengerjaan' => 'menunggu',
            ]);
        }

        $pesanan->update(['status_pesanan' => 'dalam_produksi']);

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal kerja bengkel berhasil dibuat. Pesanan aktif dalam lini produksi.');
    }

    public function updateStatus(Request $request, $id_jadwal)
    {
        $request->validate([
            'status_pengerjaan' => 'required|in:menunggu,diproses,selesai',
            'foto_progres'      => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        $jadwal = JadwalProduksi::findOrFail($id_jadwal);
        $updateData = ['status_pengerjaan' => $request->status_pengerjaan];

        if ($request->hasFile('foto_progres')) {
            $path = $request->file('foto_progres')->store('progres_produksi', 'public');
            $updateData['foto_progres'] = $path;
        }

        $jadwal->update($updateData);

        // Cek apakah semua 4 subtahap sudah selesai
        $sisaBelumSelesai = JadwalProduksi::where('id_pesanan', $jadwal->id_pesanan)
            ->where('status_pengerjaan', '!=', 'selesai')
            ->count();

        if ($sisaBelumSelesai === 0) {
            PesananCustom::where('id_pesanan', $jadwal->id_pesanan)->update(['status_pesanan' => 'selesai']);
        } else {
            PesananCustom::where('id_pesanan', $jadwal->id_pesanan)->update(['status_pesanan' => 'dalam_produksi']);
        }

        return redirect()->route('admin.jadwal.index')->with('success', 'Status pengerjaan & foto bukti progres berhasil diperbarui.');
    }
}