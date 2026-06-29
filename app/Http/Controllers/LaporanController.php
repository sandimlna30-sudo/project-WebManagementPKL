<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Siswa;
use App\Models\Pembimbing;
use App\Models\Komentar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    // Lihat semua laporan
    public function index()
    {
        // Untuk koordinator, guru, dan pembimbing bisa lihat semua laporan
        $userRole = Auth::user()->role;
        
        if ($userRole == 'pembimbing') {
            // Pembimbing hanya melihat laporan yang dia buat
            $pembimbing = Pembimbing::where('id_pengguna', Auth::id())->first();
            
            if (!$pembimbing) {
                return redirect()->back()->with('error', 'Data pembimbing tidak ditemukan');
            }
            
            $laporan = Laporan::where('id_pembimbing', $pembimbing->id_pembimbing)
                            ->with('siswa.pengguna')
                            ->orderBy('tgl_laporan', 'desc')
                            ->get();
        } else {
            // Koordinator dan guru bisa melihat semua laporan
            $laporan = Laporan::with(['siswa.pengguna', 'pembimbing.pengguna'])
                            ->orderBy('tgl_laporan', 'desc')
                            ->get();
        }
        
        return view('laporan.index', compact('laporan'));
    }
    
    // Form buat laporan
    public function create()
    {
        $siswaList = Siswa::with('pengguna')->get();
        return view('laporan.create', compact('siswaList'));
    }
    
    // Simpan laporan
    public function store(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required|exists:siswa,id_siswa',
            'periode_laporan' => 'required|string|max:50',
            'ringkasan_kegiatan' => 'required|string',
            'nilai_kinerja' => 'nullable|integer|min:0|max:100',
            'catatan_pembimbing' => 'nullable|string',
        ]);
        
        $pembimbing = Pembimbing::where('id_pengguna', Auth::id())->first();
        
        Laporan::create([
            'id_siswa' => $request->id_siswa,
            'id_pembimbing' => $pembimbing->id_pembimbing,
            'tgl_laporan' => date('Y-m-d'),
            'periode_laporan' => $request->periode_laporan,
            'ringkasan_kegiatan' => $request->ringkasan_kegiatan,
            'nilai_kinerja' => $request->nilai_kinerja,
            'catatan_pembimbing' => $request->catatan_pembimbing,
            'status_laporan' => 'final',
        ]);
        
        return redirect()->route('laporan.index')
            ->with('success', 'Laporan perkembangan berhasil dibuat!');
    }
    
    // Lihat detail laporan
    public function show($id)
    {
        $laporan = Laporan::with(['siswa.pengguna', 'pembimbing.pengguna'])->findOrFail($id);
        return view('laporan.show', compact('laporan'));
    }
    
    // Form edit laporan
    public function edit($id)
    {
        $laporan = Laporan::findOrFail($id);
        $siswaList = Siswa::with('pengguna')->get();
        return view('laporan.edit', compact('laporan', 'siswaList'));
    }
    
    // Update laporan
    public function update(Request $request, $id)
    {
        $laporan = Laporan::findOrFail($id);
        
        $request->validate([
            'periode_laporan' => 'required|string|max:50',
            'ringkasan_kegiatan' => 'required|string',
            'nilai_kinerja' => 'nullable|integer|min:0|max:100',
            'catatan_pembimbing' => 'nullable|string',
        ]);
        
        $laporan->update([
            'periode_laporan' => $request->periode_laporan,
            'ringkasan_kegiatan' => $request->ringkasan_kegiatan,
            'nilai_kinerja' => $request->nilai_kinerja,
            'catatan_pembimbing' => $request->catatan_pembimbing,
        ]);
        
        return redirect()->route('laporan.index')
            ->with('success', 'Laporan berhasil diupdate!');
    }
    
    // Hapus laporan
    public function destroy($id)
    {
        $laporan = Laporan::findOrFail($id);
        $laporan->delete();
        
        return redirect()->route('laporan.index')
            ->with('success', 'Laporan berhasil dihapus!');
    }
    
    // Untuk guru - lihat semua laporan siswa
    public function indexGuru()
    {
        $laporan = Laporan::with(['siswa.pengguna', 'pembimbing.pengguna'])
                        ->orderBy('tgl_laporan', 'desc')
                        ->get();
        
        return view('laporan.index_guru', compact('laporan'));
    }

    // Untuk koordinator - lihat semua laporan (read-only)
    public function indexKoordinator()
    {
        $laporan = Laporan::with(['siswa.pengguna', 'pembimbing.pengguna'])
                        ->orderBy('tgl_laporan', 'desc')
                        ->get();
        
        return view('laporan.index_koordinator', compact('laporan'));
    }

    // Untuk pembimbing - lihat komentar dari guru
    public function komentarPembimbing()
    {
        $komentar = Komentar::with(['siswa.pengguna', 'guru'])
                            ->orderBy('created_at', 'desc')
                            ->get();
        return view('pembimbing.komentar', compact('komentar'));
    }
}