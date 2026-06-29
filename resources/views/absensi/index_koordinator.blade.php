@extends('layouts.admin')

@section('title', 'Manajemen Absensi')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-calendar-check text-blue-500 mr-2"></i> Manajemen Absensi PKL
    </h1>
    <p class="text-gray-600">Kelola data absensi siswa (CRUD lengkap untuk backup)</p>
</div>

<div class="mb-4 flex gap-3">
    <a href="{{ route('absensi.koordinator.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
        <i class="fas fa-plus-circle"></i> Tambah Absensi
    </a>
    <a href="{{ url('/absensi-pembimbing') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
        <i class="fas fa-eye"></i> Mode Validasi (Read Only)
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Siswa</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam Masuk</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam Pulang</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Validasi</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($absensi as $a)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($a->tanggal)->format('d/m/Y') }}</td>
                    <td class="px-4 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <span class="font-medium text-gray-900">{{ $a->siswa->pengguna->nama ?? '-' }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $a->jam_masuk ?? '-' }}</td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $a->jam_pulang ?? '-' }}</td>
                    <td class="px-4 py-4 whitespace-nowrap">
                        @if($a->status_absen == 'hadir')
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800"><i class="fas fa-check-circle"></i> Hadir</span>
                        @elseif($a->status_absen == 'izin')
                            <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800"><i class="fas fa-envelope"></i> Izin</span>
                        @elseif($a->status_absen == 'sakit')
                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800"><i class="fas fa-thermometer-half"></i> Sakit</span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800"><i class="fas fa-times-circle"></i> Alpha</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap">
                        @if($a->status_validasi == 'disetujui')
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800"><i class="fas fa-check"></i> Disetujui</span>
                        @elseif($a->status_validasi == 'ditolak')
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800"><i class="fas fa-times"></i> Ditolak</span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800"><i class="fas fa-clock"></i> Pending</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('absensi.koordinator.edit', $a->id_absensi) }}" 
                               class="text-yellow-600 hover:text-yellow-800 transition">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('absensi.koordinator.destroy', $a->id_absensi) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 transition" onclick="return confirm('Yakin hapus absensi ini?')">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-10 text-center text-gray-500">
                        <i class="fas fa-calendar-times text-4xl mb-2 block"></i>
                        <p>Belum ada data absensi</p>
                        <a href="{{ route('absensi.koordinator.create') }}" class="text-blue-500 hover:underline mt-2 inline-block">
                            <i class="fas fa-plus-circle"></i> Tambah absensi pertama
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    <a href="{{ url('/dashboard-koordinator') }}" class="text-gray-500 hover:text-gray-700 inline-flex items-center gap-1">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>
@endsection