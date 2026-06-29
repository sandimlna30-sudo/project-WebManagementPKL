<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Absensi - PKL</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; border-radius: 15px; padding: 20px; }
        h1 { color: #2c3e50; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #2c3e50; color: white; }
        .btn { background: #3498db; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 15px; }
        .status-pending { background: #f39c12; color: white; padding: 3px 8px; border-radius: 20px; font-size: 11px; }
        .status-disetujui { background: #27ae60; color: white; padding: 3px 8px; border-radius: 20px; font-size: 11px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📋 Riwayat Absensi PKL</h1>
        <a href="{{ url('/absensi/create') }}" class="btn">+ Absen Sekarang</a>
        <a href="{{ url('/dashboard-siswa') }}" style="float: right;">← Kembali</a>

        <table>
            <thead>
                <tr><th>Tanggal</th><th>Jam Masuk</th><th>Jam Pulang</th><th>Status</th><th>Foto</th></tr>
            </thead>
            <tbody>
                @forelse($absensi as $a)
                <tr>
                    <td>{{ $a->tanggal }}</td>
                    <td>{{ $a->jam_masuk ?? '-' }}</td>
                    <td>{{ $a->jam_pulang ?? '-' }}</td>
                    <td><span class="status-{{ $a->status_validasi }}">{{ $a->status_validasi }}</span></td>
                    <td><a href="{{ asset('storage/'.$a->foto_selfie) }}" target="_blank">Lihat</a></td>
                </tr>
                @empty
                    <tr><td colspan="5">Belum ada data absensi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>