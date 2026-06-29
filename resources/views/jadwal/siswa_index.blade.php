@extends('layouts.admin')

@section('title', 'Jadwal PKL Siswa')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-calendar-alt text-blue-500 mr-2"></i> Jadwal PKL Siswa
    </h1>
    <p class="text-gray-600">Lihat jadwal kegiatan Praktik Kerja Lapangan</p>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kegiatan</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($jadwal as $j)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-calendar-check text-blue-500"></i>
                            <span class="font-medium text-gray-900">{{ $j->judul }}</span>
                        </div>
                        @if($j->deskripsi)
                            <p class="text-xs text-gray-500 mt-1">{{ Str::limit($j->deskripsi, 50) }}</p>
                        @endif
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">
                        <div class="flex items-center gap-1">
                            <span>{{ \Carbon\Carbon::parse($j->tanggal_mulai)->format('d/m/Y') }}</span>
                            <i class="fas fa-arrow-right text-xs text-gray-400"></i>
                            <span>{{ \Carbon\Carbon::parse($j->tanggal_selesai)->format('d/m/Y') }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">
                        @if($j->jam_mulai && $j->jam_selesai)
                            <div class="flex items-center gap-1">
                                <i class="fas fa-clock text-gray-400 text-xs"></i>
                                <span>{{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }}</span>
                                <i class="fas fa-arrow-right text-xs text-gray-400"></i>
                                <span>{{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}</span>
                            </div>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">
                        @if($j->lokasi)
                            <div class="flex items-center gap-1">
                                <i class="fas fa-map-marker-alt text-red-400 text-xs"></i>
                                <span>{{ $j->lokasi }}</span>
                            </div>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        @if($j->status == 'aktif')
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                <i class="fas fa-play-circle"></i> Aktif
                            </span>
                        @elseif($j->status == 'selesai')
                            <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                                <i class="fas fa-check-circle"></i> Selesai
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                                <i class="fas fa-ban"></i> Dibatalkan
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-10 text-center text-gray-500">
                        <i class="fas fa-calendar-times text-4xl mb-2 block"></i>
                        <p>Belum ada jadwal kegiatan</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('dashboard.siswa') }}" class="text-gray-500 hover:text-gray-700 inline-flex items-center gap-1">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>
@endsection