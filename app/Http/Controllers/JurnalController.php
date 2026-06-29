<?php

namespace App\Http\Controllers;

use App\Models\Jurnal;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JurnalController extends Controller
{
    // ==================== METHOD UNTUK SISWA ====================
    
    // Method untuk mendapatkan atau membuat data siswa
    private function getSiswa()
    {
        $siswa = Siswa::where('id_pengguna', Auth::id())->first();
        
        // Jika siswa tidak ditemukan, buat data siswa default
        if (!$siswa) {
            $siswa = Siswa::create([
                'id_pengguna' => Auth::id(),
                'nisn' => '000' . Auth::id(),
                'asal_sekolah' => 'SMK Contoh',
                'jurusan' => 'RPL',
                'kelas' => '12',
                'status_pkl' => 'aktif',
            ]);
        }
        
        return $siswa;
    }

    // Menampilkan daftar jurnal (Siswa)
    public function index()
    {
        $siswa = $this->getSiswa();
        
        $jurnal = Jurnal::where('id_siswa', $siswa->id_siswa)
                        ->orderBy('tanggal', 'desc')
                        ->get();
                        
        return view('jurnal.index', compact('jurnal'));
    }

    // Menampilkan form tambah jurnal
    public function create()
    {
        return view('jurnal.create');
    }

    // Menyimpan jurnal baru
    public function store(Request $request)
    {
        $request->validate([
            'kegiatan' => 'required|string',
            'hasil_kegiatan' => 'nullable|string',
        ]);

        $siswa = $this->getSiswa();

        Jurnal::create([
            'id_siswa' => $siswa->id_siswa,
            'tanggal' => date('Y-m-d'),
            'kegiatan' => $request->kegiatan,
            'hasil_kegiatan' => $request->hasil_kegiatan,
            'status_verifikasi' => 'pending',
        ]);

        return redirect()->route('jurnal.index')
            ->with('success', '✅ Jurnal berhasil disimpan!');
    }

    // Menampilkan form edit jurnal
    public function edit($id)
    {
        $jurnal = Jurnal::findOrFail($id);
        
        // Pastikan jurnal milik siswa yang login
        $siswa = $this->getSiswa();
        if ($jurnal->id_siswa != $siswa->id_siswa) {
            abort(403, 'Unauthorized access.');
        }
        
        return view('jurnal.edit', compact('jurnal'));
    }

    // Mengupdate jurnal
    public function update(Request $request, $id)
    {
        $jurnal = Jurnal::findOrFail($id);
        
        $request->validate([
            'kegiatan' => 'required|string',
            'hasil_kegiatan' => 'nullable|string',
        ]);

        $jurnal->update([
            'kegiatan' => $request->kegiatan,
            'hasil_kegiatan' => $request->hasil_kegiatan,
        ]);

        return redirect()->route('jurnal.index')
            ->with('success', '✅ Jurnal berhasil diupdate!');
    }

    // Menghapus jurnal
    public function destroy($id)
    {
        $jurnal = Jurnal::findOrFail($id);
        $jurnal->delete();

        return redirect()->route('jurnal.index')
            ->with('success', '✅ Jurnal berhasil dihapus!');
    }

    // ==================== METHOD UNTUK PEMBIMBING ====================

    // Untuk pembimbing - lihat semua jurnal siswa
    public function indexPembimbing()
    {
        $jurnal = Jurnal::with(['siswa.pengguna'])
                        ->orderBy('tanggal', 'desc')
                        ->get();
        
        return view('jurnal.index_pembimbing', compact('jurnal'));
    }

    // Untuk pembimbing - verifikasi jurnal
    public function verifikasi(Request $request, $id)
    {
        $jurnal = Jurnal::findOrFail($id);
        
        $request->validate([
            'status_verifikasi' => 'required|in:disetujui,ditolak',
            'catatan_pembimbing' => 'nullable|string',
        ]);
        
        $jurnal->update([
            'status_verifikasi' => $request->status_verifikasi,
            'catatan_pembimbing' => $request->catatan_pembimbing,
        ]);
        
        return redirect()->back()->with('success', '✅ Jurnal berhasil diverifikasi!');
    }
}