<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Laporan;
use App\Models\Absensi;
use App\Models\Jurnal;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardGuruController extends Controller
{
    public function index()
    {
        // Pastikan user adalah guru
        if (Auth::user()->role != 'guru') {
            abort(403, 'Unauthorized access.');
        }
        
        // Statistik
        $totalSiswa = Siswa::count();
        $siswaAktif = Siswa::where('status_pkl', 'aktif')->count();
        
        // Laporan perkembangan
        $laporan = Laporan::with(['siswa.pengguna', 'pembimbing.pengguna'])
                          ->orderBy('tgl_laporan', 'desc')
                          ->limit(10)
                          ->get();
        
        // Absensi hari ini
        $today = date('Y-m-d');
        $absensiHariIni = Absensi::where('tanggal', $today)->count();
        $siswaHadir = Absensi::where('tanggal', $today)->whereNotNull('jam_masuk')->count();
        
        // Jurnal hari ini
        $jurnalHariIni = Jurnal::where('tanggal', $today)->count();
        
        // Tugas
        $tugasPending = Tugas::where('status_tugas', 'pending')->count();
        $tugasSelesai = Tugas::where('status_tugas', 'selesai')->count();
        
        // Data untuk chart (7 hari terakhir - absensi)
        $chartAbsensi = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $chartAbsensi[] = [
                'tanggal' => date('d/m', strtotime($date)),
                'hadir' => Absensi::where('tanggal', $date)->whereNotNull('jam_masuk')->count(),
            ];
        }
        
        // Data untuk chart (7 hari terakhir - jurnal)
        $chartJurnal = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $chartJurnal[] = [
                'tanggal' => date('d/m', strtotime($date)),
                'jurnal' => Jurnal::where('tanggal', $date)->count(),
            ];
        }
        
        return view('dashboard_guru', compact(
            'totalSiswa', 'siswaAktif', 'laporan',
            'absensiHariIni', 'siswaHadir', 'jurnalHariIni',
            'tugasPending', 'tugasSelesai',
            'chartAbsensi', 'chartJurnal'
        ));
    }
}