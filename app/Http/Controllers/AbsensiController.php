<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    // Untuk siswa - lihat riwayat absensi sendiri
    public function index()
    {
        $siswa = Siswa::where('id_pengguna', Auth::id())->first();
        
        if (!$siswa) {
            return redirect()->back()->with('error', 'Data siswa tidak ditemukan. Hubungi koordinator.');
        }
        
        $absensi = Absensi::where('id_siswa', $siswa->id_siswa)
                          ->orderBy('tanggal', 'desc')
                          ->get();
                          
        return view('absensi.index', compact('absensi'));
    }

    // Untuk siswa - form absensi
    public function create()
    {
        return view('absensi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_absen' => 'required|in:datang,pulang',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'lokasi' => 'required',
        ]);

        $siswa = Siswa::where('id_pengguna', Auth::id())->first();
        
        if (!$siswa) {
            $siswa = Siswa::create([
                'id_pengguna' => Auth::id(),
                'nisn' => '000' . Auth::id(),
                'asal_sekolah' => 'SMK Contoh',
                'status_pkl' => 'aktif',
            ]);
        }
        
        $today = date('Y-m-d');
        
        // Upload foto
        $foto = $request->file('foto');
        $prefix = $request->jenis_absen == 'datang' ? 'datang' : 'pulang';
        $fotoName = date('Ymd_His') . '_' . Auth::user()->username . '_' . $prefix . '.' . $foto->extension();
        $foto->move(public_path('uploads/absensi'), $fotoName);
        
        // Cari atau buat record absensi hari ini
        $absensi = Absensi::firstOrNew([
            'id_siswa' => $siswa->id_siswa,
            'tanggal' => $today,
        ]);
        
        if ($request->jenis_absen == 'datang') {
            // Absen datang: isi jam_masuk dan foto_masuk
            $absensi->jam_masuk = date('H:i:s');
            $absensi->foto_selfie = 'uploads/absensi/' . $fotoName;
            $absensi->status_absen = 'hadir';
            $absensi->status_validasi = 'pending';
            $message = 'Absen datang berhasil! Jam: ' . date('H:i:s');
        } else {
            // Absen pulang: isi jam_pulang dan foto_pulang
            if (!$absensi->jam_masuk) {
                return redirect()->back()->with('error', 'Silakan absen datang terlebih dahulu!');
            }
            $absensi->jam_pulang = date('H:i:s');
            $absensi->foto_pulang = 'uploads/absensi/' . $fotoName;
            $message = 'Absen pulang berhasil! Jam: ' . date('H:i:s');
        }
        
        $absensi->save();
        
        return redirect()->back()->with('success', $message);
    }

    // ==================== PEMBIMBING ====================
    
    // lihat semua absensi siswa
    public function indexPembimbing()
    {
        // Untuk koordinator, bisa lihat semua absensi tanpa perlu data pembimbing
        $absensi = Absensi::with(['siswa.pengguna'])
                        ->orderBy('tanggal', 'desc')
                        ->get();
        
        return view('absensi.index_pembimbing', compact('absensi'));
    }

    // Untuk pembimbing - validasi absensi
    public function validasi(Request $request, $id)
    {
        $absensi = Absensi::findOrFail($id);
        
        $request->validate([
            'status_validasi' => 'required|in:disetujui,ditolak',
        ]);
        
        $absensi->update([
            'status_validasi' => $request->status_validasi,
        ]);
        
        return redirect()->back()->with('success', '✅ Absensi berhasil divalidasi!');
    }

    // KOORDINATOR
    // Untuk koordinator - lihat semua absensi (CRUD)
    public function indexKoordinator()
    {
        $absensi = Absensi::with(['siswa.pengguna'])
                        ->orderBy('tanggal', 'desc')
                        ->get();
        
        return view('absensi.index_koordinator', compact('absensi'));
    }

    // Untuk koordinator - form tambah absensi manual
    public function createKoordinator()
    {
        $siswaList = Siswa::with('pengguna')->get();
        return view('absensi.create_koordinator', compact('siswaList'));
    }

    // Untuk koordinator - simpan absensi manual
    public function storeKoordinator(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required|exists:siswa,id_siswa',
            'tanggal' => 'required|date',
            'jam_masuk' => 'nullable',
            'jam_pulang' => 'nullable',
            'status_absen' => 'required|in:hadir,izin,sakit,alpha',
            'status_validasi' => 'required|in:pending,disetujui,ditolak',
        ]);

        Absensi::create([
            'id_siswa' => $request->id_siswa,
            'tanggal' => $request->tanggal,
            'jam_masuk' => $request->jam_masuk,
            'jam_pulang' => $request->jam_pulang,
            'status_absen' => $request->status_absen,
            'status_validasi' => $request->status_validasi,
            'foto_selfie' => $request->foto_selfie ?? null,
        ]);

        return redirect()->route('absensi.koordinator.index')
            ->with('success', 'Data absensi berhasil ditambahkan!');
    }

    // Untuk koordinator - edit absensi
    public function editKoordinator($id)
    {
        $absensi = Absensi::with('siswa.pengguna')->findOrFail($id);
        $siswaList = Siswa::with('pengguna')->get();
        return view('absensi.edit_koordinator', compact('absensi', 'siswaList'));
    }

    // Untuk koordinator - update absensi
    public function updateKoordinator(Request $request, $id)
    {
        $absensi = Absensi::findOrFail($id);

        $request->validate([
            'id_siswa' => 'required|exists:siswa,id_siswa',
            'tanggal' => 'required|date',
            'jam_masuk' => 'nullable',
            'jam_pulang' => 'nullable',
            'status_absen' => 'required|in:hadir,izin,sakit,alpha',
            'status_validasi' => 'required|in:pending,disetujui,ditolak',
        ]);

        $absensi->update([
            'id_siswa' => $request->id_siswa,
            'tanggal' => $request->tanggal,
            'jam_masuk' => $request->jam_masuk,
            'jam_pulang' => $request->jam_pulang,
            'status_absen' => $request->status_absen,
            'status_validasi' => $request->status_validasi,
        ]);

        return redirect()->route('absensi.koordinator.index')
            ->with('success', 'Data absensi berhasil diupdate!');
    }

    // Untuk koordinator - hapus absensi
    public function destroyKoordinator($id)
    {
        $absensi = Absensi::findOrFail($id);
        $absensi->delete();

        return redirect()->route('absensi.koordinator.index')
            ->with('success', 'Data absensi berhasil dihapus!');
    }
}