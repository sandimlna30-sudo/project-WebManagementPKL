<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Jurnal;
use App\Models\Tugas;
use App\Models\Laporan;
use App\Models\Komentar;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruController extends Controller
{
    // Rekap Absensi
    public function rekapAbsensi()
    {
        $absensi = Absensi::with(['siswa.pengguna'])
                          ->orderBy('tanggal', 'desc')
                          ->get();
        return view('guru.rekap_absensi', compact('absensi'));
    }

    // Rekap Jurnal
    public function rekapJurnal()
    {
        $jurnal = Jurnal::with(['siswa.pengguna'])
                        ->orderBy('tanggal', 'desc')
                        ->get();
        return view('guru.rekap_jurnal', compact('jurnal'));
    }

    // Progres Tugas
    public function progresTugas()
    {
        $tugas = Tugas::with(['siswa.pengguna', 'pembimbing.pengguna'])
                      ->orderBy('deadline', 'asc')
                      ->get();
        return view('guru.progres_tugas', compact('tugas'));
    }

    // Komentar
    // Lihat komentar yang sudah dikirim
    public function komentar()
    {
        $komentar = Komentar::with(['siswa.pengguna'])
                            ->where('id_guru', Auth::id())
                            ->orderBy('created_at', 'desc')
                            ->get();
        $siswaList = Siswa::with('pengguna')->get();
        return view('guru.komentar', compact('komentar', 'siswaList'));
    }

    // Kirim komentar
    public function storeKomentar(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required|exists:siswa,id_siswa',
            'komentar' => 'required|string',
        ]);

        Komentar::create([
            'id_siswa' => $request->id_siswa,
            'id_guru' => Auth::id(),
            'komentar' => $request->komentar,
            'status' => 'aktif',
        ]);

        return redirect()->back()->with('success', 'Komentar berhasil dikirim!');
    }
}