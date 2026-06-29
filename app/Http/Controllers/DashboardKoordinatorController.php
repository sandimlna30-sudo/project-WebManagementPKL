<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Pembimbing;
use App\Models\Guru;
use App\Models\Absensi;
use App\Models\Jurnal;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardKoordinatorController extends Controller
{
    public function index()
    {
        // Pastikan user adalah koordinator
        if (Auth::user()->role != 'koordinator') {
            abort(403, 'Unauthorized access.');
        }
        
        // Statistik
        $totalSiswa = Siswa::count();
        $totalPembimbing = Pembimbing::count();
        $totalGuru = Guru::count();
        $siswaAktif = Siswa::where('status_pkl', 'aktif')->count();
        
        // Absensi hari ini
        $today = date('Y-m-d');
        $absensiHariIni = Absensi::where('tanggal', $today)->count();
        $siswaHadir = Absensi::where('tanggal', $today)->whereNotNull('jam_masuk')->count();
        
        // Jurnal hari ini
        $jurnalHariIni = Jurnal::where('tanggal', $today)->count();
        
        // Tugas pending
        $tugasPending = Tugas::where('status_tugas', 'pending')->count();
        
        // Data untuk chart (7 hari terakhir)
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $chartData[] = [
                'tanggal' => date('d/m', strtotime($date)),
                'hadir' => Absensi::where('tanggal', $date)->whereNotNull('jam_masuk')->count(),
            ];
        }
        
        return view('dashboard_koordinator', compact(
            'totalSiswa', 'totalPembimbing', 'totalGuru', 'siswaAktif',
            'absensiHariIni', 'siswaHadir', 'jurnalHariIni', 'tugasPending',
            'chartData'
        ));
    }
}