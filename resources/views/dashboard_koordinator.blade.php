@extends('layouts.admin')

@section('title', 'Dashboard Koordinator')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold" text-gray-800>Dashboard Koordinator</h1>
    <p class="text-gray-600">Selamat datang, {{ Auth::user()->nama }}!</p>
</div>

{{-- Statistik Cards --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-white rounded-x1 shadow-md p-5 border-l-4 border-blue-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500">Total Peserta PKL</p>
                <p class="text-2xl font-bold">{{ $totalSiswa }}</p>
            </div>
            <div class="text-blue-500 text-3xl">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-x1 shadow-md p-5 border-l-4 border-green-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Siswa Aktif</p>
                <p class="text-2xl font-bold">{{ $siswaAktif }}</p>
            </div>
            <div class="text-green-500 text-3xl">
                <i class="fas fa-user-check"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-x1 shadow-md p-5 border-l-4 border-yellow-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Absensi Hari Ini</p>
                <p class="text-2xl font-bold">{{ $absensiHariIni }}</p>
            </div>
            <div class="text-yellow-500 text-3xl">
                <i class="fas fa-calendar-check"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-x1 shadow-md p-5 border-l-4 border-purple-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Tugas Pending</p>
                <p class="text-2xl font-bold">{{ $tugasPending }}</p>
            </div>
            <div class="text-purple-500 text-3xl">
                <i class="fas fa-tasks"></i>
            </div>
        </div>
    </div>
</div>

{{-- Menu Cepat --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    <a href="{{ url('/siswa') }}" class="bg-white rounded-xl shadow-md p-5 hover:shadow-lg transition flex items-center gap-4">
        <div>
            <h3 class="font-semibold text-gray-800">Data Peserta PKL</h3>
            <p class="text-gray-500 text-sm">Kelola data siswa</p>
        </div>
    </a>
    <a href="{{ url('/absensi-pembimbing') }}" class="bg-white rounded-xl shadow-md p-5 hover:shadow-lg transition flex items-center gap-4">
        <div>
            <h3 class="font-semibold text-gray-800">Validasi Absensi</h3>
            <p class="text-gray-500 text-sm">Lihat dan validasi absensi</p>
        </div>
    </a>
    <a href="{{ url('/jurnal-pembimbing') }}" class="bg-white rounded-xl shadow-md p-5 hover:shadow-lg transition flex items-center gap-4">
        <div>
            <h3 class="font-semibold text-gray-800">Verifikasi Jurnal</h3>
            <p class="text-gray-500 text-sm">Periksa jurnal harian</p>
        </div>
    </a>
    <a href="{{ url('/tugas-pembimbing') }}" class="bg-white rounded-xl shadow-md p-5 hover:shadow-lg transition flex items-center gap-4">
        <div>
            <h3 class="font-semibold text-gray-800">Kelola Tugas</h3>
            <p class="text-gray-500 text-sm">Beri dan pantau tugas</p>
        </div>
    </a>
    <a href="{{ url('/laporan') }}" class="bg-white rounded-xl shadow-md p-5 hover:shadow-lg transition flex items-center gap-4">
        <div>
            <h3 class="font-semibold text-gray-800">Laporan PKL</h3>
            <p class="text-gray-500 text-sm">Lihat laporan perkembangan</p>
        </div>
    </a>
    <a href="{{ url('/administrasi') }}" class="bg-white rounded-xl shadow-md p-5 hover:shadow-lg transition flex items-center gap-4">
        <div>
            <h3 class="font-semibold text-gray-800">Administrasi</h3>
            <p class="text-gray-500 text-sm">Kelola keuangan PKL</p>
        </div>
    </a>
</div>
@endsection
    
    


        {{-- <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Koordinator - Sistem Manajemen PKL</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
        }
        
        /* Header */
        .header {
            background: #2c3e50;
            color: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
        }
        .header h1 { font-size: 20px; }
        .user-info { display: flex; gap: 20px; align-items: center; }
        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
        }
        
        /* Sidebar */
        .sidebar {
            width: 260px;
            background: #34495e;
            position: fixed;
            top: 60px;
            left: 0;
            bottom: 0;
            overflow-y: auto;
        }
        .sidebar ul {
            list-style: none;
            padding: 20px 0;
        }
        .sidebar ul li a {
            display: block;
            padding: 12px 25px;
            color: #ecf0f1;
            text-decoration: none;
            border-left: 3px solid transparent;
            transition: all 0.3s;
        }
        .sidebar ul li a:hover, .sidebar ul li a.active {
            background: #2c3e50;
            border-left-color: #3498db;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 260px;
            margin-top: 60px;
            padding: 25px;
        }
        
        /* Stat Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-card .icon { font-size: 40px; margin-bottom: 10px; }
        .stat-card .value { font-size: 28px; font-weight: bold; color: #2c3e50; }
        .stat-card .label { color: #7f8c8d; font-size: 14px; margin-top: 5px; }
        
        /* Welcome Card */
        .welcome-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        /* Menu Grid */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .menu-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .menu-card:hover { transform: translateY(-5px); }
        .menu-card .icon { font-size: 45px; margin-bottom: 15px; }
        .menu-card h3 { margin-bottom: 10px; color: #2c3e50; }
        .menu-card p { color: #7f8c8d; font-size: 13px; margin-bottom: 15px; }
        .btn-menu {
            background: #3498db;
            color: white;
            padding: 8px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
        }
        
        /* Chart */
        .chart-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .chart-title { margin-bottom: 15px; color: #2c3e50; }
        .chart-bars {
            display: flex;
            align-items: flex-end;
            gap: 15px;
            height: 200px;
        }
        .bar-item {
            flex: 1;
            text-align: center;
        }
        .bar {
            background: #3498db;
            height: var(--height);
            min-height: 5px;
            border-radius: 5px 5px 0 0;
            transition: height 0.5s;
        }
        .bar-label { margin-top: 8px; font-size: 12px; color: #666; }
        
        @media (max-width: 768px) {
            .sidebar { width: 70px; }
            .sidebar ul li a span { display: none; }
            .main-content { margin-left: 70px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>Sistem Manajemen Praktik Kerja Lapangan (PKL)</h1>
        <div class="user-info">
            <span>👤 {{ Auth::user()->nama }} (Koordinator)</span>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="logout-btn" style="background:#e74c3c; border:none; cursor:pointer;">Logout</button>
            </form>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <ul>
            <li><a href="#" class="active">🏠 <span>Dashboard</span></a></li>
            <li><a href="#">👥 <span>Manajemen Peserta</span></a></li>
            <li><a href="#">📷 <span>Absensi</span></a></li>
            <li><a href="#">📝 <span>Jurnal</span></a></li>
            <li><a href="#">📋 <span>Tugas</span></a></li>
            <li><a href="#">📊 <span>Laporan</span></a></li>
            <li><a href="#">📄 <span>Dokumen</span></a></li>
            <li><a href="#">💰 <span>Administrasi</span></a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Welcome Card -->
        <div class="welcome-card">
            <h2>Selamat Datang, {{ Auth::user()->nama }}!</h2>
            <p>Berikut ringkasan kegiatan PKL di PT Akara Natura Nusantara.</p>
        </div>

        <!-- Statistik -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon">👨‍🎓</div>
                <div class="value">{{ $totalSiswa }}</div>
                <div class="label">Total Peserta PKL</div>
            </div>
            <div class="stat-card">
                <div class="icon">✅</div>
                <div class="value">{{ $siswaAktif }}</div>
                <div class="label">Siswa Aktif</div>
            </div>
            <div class="stat-card">
                <div class="icon">📷</div>
                <div class="value">{{ $absensiHariIni }}</div>
                <div class="label">Absensi Hari Ini</div>
            </div>
            <div class="stat-card">
                <div class="icon">📝</div>
                <div class="value">{{ $jurnalHariIni }}</div>
                <div class="label">Jurnal Hari Ini</div>
            </div>
            <div class="stat-card">
                <div class="icon">⏳</div>
                <div class="value">{{ $tugasPending }}</div>
                <div class="label">Tugas Pending</div>
            </div>
            <div class="stat-card">
                <div class="icon">👨‍🏫</div>
                <div class="value">{{ $totalPembimbing }}</div>
                <div class="label">Pembimbing</div>
            </div>
        </div>

        <!-- Menu Cepat -->
        <div class="menu-grid">
            <div class="menu-card">
                <div class="icon">👥</div>
                <h3>Data Peserta PKL</h3>
                <p>Kelola data siswa, pembimbing, dan guru</p>
                <a href="#" class="btn-menu">Kelola →</a>
            </div>
            <div class="menu-card">
                <div class="icon">📷</div>
                <h3>Validasi Absensi</h3>
                <p>Lihat dan validasi absensi siswa</p>
                <a href="#" class="btn-menu">Lihat →</a>
            </div>
            <div class="menu-card">
                <div class="icon">📝</div>
                <h3>Verifikasi Jurnal</h3>
                <p>Periksa dan verifikasi jurnal harian</p>
                <a href="#" class="btn-menu">Lihat →</a>
            </div>
            <div class="menu-card">
                <div class="icon">📋</div>
                <h3>Monitoring Tugas</h3>
                <p>Pantau progres tugas siswa</p>
                <a href="#" class="btn-menu">Pantau →</a>
            </div>
            <div class="menu-card">
                <div class="icon">📊</div>
                <h3>Laporan PKL</h3>
                <p>Lihat laporan perkembangan siswa</p>
                <a href="#" class="btn-menu">Lihat →</a>
            </div>
            <div class="menu-card">
                <div class="icon">💰</div>
                <h3>Administrasi</h3>
                <p>Kelola pembayaran dan dokumen</p>
                <a href="#" class="btn-menu">Kelola →</a>
            </div>
        </div>

        <!-- Grafik Absensi 7 Hari -->
        <div class="chart-container">
            <h3 class="chart-title">📊 Grafik Absensi 7 Hari Terakhir</h3>
            <div class="chart-bars">
                @foreach($chartData as $data)
                <div class="bar-item">
                    <div class="bar" style="height: {{ min(($data['hadir'] / max($chartData[0]['hadir'], 1)) * 150, 150) }}px;"></div>
                    <div class="bar-label">{{ $data['tanggal'] }}<br>({{ $data['hadir'] }})</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</body>
</html> --}}