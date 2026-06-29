<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use App\Models\Siswa;
use App\Models\Pembimbing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    // Untuk siswa - melihat tugasnya sendiri
    public function indexSiswa()
    {
        $siswa = Siswa::where('id_pengguna', Auth::id())->first();
        
        if (!$siswa) {
            return redirect()->back()->with('error', 'Data siswa tidak ditemukan');
        }
        
        $tugas = Tugas::where('id_siswa', $siswa->id_siswa)
                      ->orderBy('deadline', 'asc')
                      ->get();
        
        return view('tugas.index_siswa', compact('tugas'));
    }
    
    // Untuk siswa - update progres tugas
    public function updateStatus(Request $request, $id)
    {
        $tugas = Tugas::findOrFail($id);
        $siswa = Siswa::where('id_pengguna', Auth::id())->first();
        
        if ($tugas->id_siswa != $siswa->id_siswa) {
            abort(403);
        }
        
        $request->validate([
            'status_tugas' => 'required|in:pending,proses,selesai',
        ]);
        
        $tugas->update([
            'status_tugas' => $request->status_tugas,
        ]);
        
        return redirect()->back()->with('success', 'Status tugas berhasil diupdate!');
    }
    
    // Lihat semua tugas siswa binaan
    public function indexPembimbing()
    {
        $tugas = Tugas::with(['siswa.pengguna', 'pembimbing.pengguna'])
                    ->orderBy('deadline', 'asc')
                    ->get();
        
        return view('tugas.index_pembimbing', compact('tugas'));
    }
    
    // Untuk pembimbing - buat tugas baru
    public function create()
    {
        $siswaList = Siswa::with('pengguna')->get();
        return view('tugas.create', compact('siswaList'));
    }
    
    public function store(Request $request)
    {
        // Logika khusus untuk 'all' harus DULUAN sebelum validasi apapun
        if ($request->id_siswa == 'all') {
            $pembimbing = Pembimbing::where('id_pengguna', Auth::id())->first();
            $siswaList = Siswa::all();
            
            if ($siswaList->isEmpty()) {
                return redirect()->back()->with('error', 'Belum ada data siswa!');
            }
            
            foreach ($siswaList as $siswa) {
                Tugas::create([
                    'id_siswa' => $siswa->id_siswa,
                    'id_pembimbing' => $pembimbing->id_pembimbing,
                    'judul_tugas' => $request->judul_tugas,
                    'deskripsi' => $request->deskripsi,
                    'tgl_diberikan' => date('Y-m-d'),
                    'deadline' => $request->deadline,
                    'status_tugas' => 'pending',
                ]);
            }
            
            return redirect()->route('tugas.pembimbing')
                ->with('success', 'Tugas berhasil diberikan kepada ' . $siswaList->count() . ' siswa!');
        }

        // Jika bukan 'all', baru lakukan validasi
        $request->validate([
            'id_siswa' => 'required|exists:siswa,id_siswa',
            'judul_tugas' => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
            'deadline' => 'required|date',
        ]);

        $pembimbing = Pembimbing::where('id_pengguna', Auth::id())->first();

        Tugas::create([
            'id_siswa' => $request->id_siswa,
            'id_pembimbing' => $pembimbing->id_pembimbing,
            'judul_tugas' => $request->judul_tugas,
            'deskripsi' => $request->deskripsi,
            'tgl_diberikan' => date('Y-m-d'),
            'deadline' => $request->deadline,
            'status_tugas' => 'pending',
        ]);

        return redirect()->route('tugas.pembimbing')
            ->with('success', 'Tugas berhasil diberikan!');
    }
    
    // Untuk pembimbing - edit tugas
    public function edit($id)
    {
        $tugas = Tugas::findOrFail($id);
        $siswaList = Siswa::with('pengguna')->get();
        return view('tugas.edit', compact('tugas', 'siswaList'));
    }

    // Hapus massal tugas
    public function destroyMultiple(Request $request)
    {
        $ids = $request->input('ids', []);

        // Konversi string menjadi array
        $idsArray = explode(',', $ids);
        $idsArray = array_filter($idsArray); // Hapus nilai kosong
        
        if (empty($idsArray)) {
            return redirect()->back()->with('error', 'Tidak ada data yang dipilih!');
        }
        
        // Hapus data
        Tugas::whereIn('id_tugas', $idsArray)->delete();
        
        return redirect()->route('tugas.pembimbing')
            ->with('success', count($idsArray) . ' tugas berhasil dihapus!');
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'id_siswa' => 'required',
            'judul_tugas' => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
            'deadline' => 'required|date',
            'status_tugas' => 'required|in:pending,proses,selesai',
        ]);

        // Jika memilih "Semua Siswa"
        if ($request->id_siswa == 'all') {
            $siswaList = Siswa::all();
            
            if ($siswaList->isEmpty()) {
                return redirect()->back()->with('error', 'Belum ada data siswa!');
            }
            
            foreach ($siswaList as $siswa) {
                Tugas::updateOrCreate(
                    [
                        'id_siswa' => $siswa->id_siswa,
                        'judul_tugas' => $request->judul_tugas,
                    ],
                    [
                        'deskripsi' => $request->deskripsi,
                        'deadline' => $request->deadline,
                        'status_tugas' => $request->status_tugas,
                    ]
                );
            }
            
            return redirect()->route('tugas.pembimbing')
                ->with('success', 'Tugas berhasil diupdate untuk semua siswa!');
        } 
        // Jika memilih satu siswa
        else {
            $request->validate([
                'id_siswa' => 'exists:siswa,id_siswa',
            ]);
            
            $tugas = Tugas::findOrFail($id);
            $tugas->update([
                'id_siswa' => $request->id_siswa,
                'judul_tugas' => $request->judul_tugas,
                'deskripsi' => $request->deskripsi,
                'deadline' => $request->deadline,
                'status_tugas' => $request->status_tugas,
            ]);
            
            return redirect()->route('tugas.pembimbing')
                ->with('success', 'Tugas berhasil diupdate!');
        }
    }
    
    public function destroy($id)
    {
        $tugas = Tugas::findOrFail($id);
        $tugas->delete();
        
        return redirect()->back()->with('success', 'Tugas berhasil dihapus!');
    }

    // Untuk koordinator - lihat semua tugas (read-only)
    public function indexKoordinator()
    {
        $tugas = Tugas::with(['siswa.pengguna', 'pembimbing.pengguna'])
                    ->orderBy('created_at', 'desc')
                    ->get();
        
        return view('tugas.index_koordinator', compact('tugas'));
    }

}