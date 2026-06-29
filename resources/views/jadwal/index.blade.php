@extends('layouts.admin')

@section('title', 'Jadwal PKL')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-calendar-alt text-blue-500 mr-2"></i> Jadwal Kegiatan PKL
    </h1>
    <p class="text-gray-600">Kelola jadwal kegiatan Praktik Kerja Lapangan</p>
</div>

<div class="mb-4">
    <a href="{{ route('jadwal.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
        <i class="fas fa-plus-circle"></i> Tambah Jadwal
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dibuat oleh</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($jadwal as $j)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-calendar-check text-blue-500"></i>
                            <span class="font-medium text-gray-900">{{ $j->judul }}</span>
                        </div>
                        @if($j->deskripsi)
                            <p class="text-xs text-gray-500 mt-1">{{ Str::limit($j->deskripsi, 60) }}</p>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ \Carbon\Carbon::parse($j->tanggal_mulai)->format('d/m/Y') }}
                        <i class="fas fa-arrow-right text-xs mx-1"></i>
                        {{ \Carbon\Carbon::parse($j->tanggal_selesai)->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        @if($j->jam_mulai && $j->jam_selesai)
                            {{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        @if($j->lokasi)
                            <i class="fas fa-map-marker-alt text-red-400 mr-1"></i> {{ $j->lokasi }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $j->pengguna->nama ?? 'Admin' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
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
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('jadwal.edit', $j->id_jadwal) }}" 
                               class="text-yellow-600 hover:text-yellow-800 transition">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('jadwal.destroy', $j->id_jadwal) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 transition" onclick="return confirm('Yakin hapus jadwal ini?')">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                        <i class="fas fa-calendar-times text-4xl mb-2 block"></i>
                        <p>Belum ada jadwal</p>
                        <a href="{{ route('jadwal.create') }}" class="text-blue-500 hover:underline mt-2 inline-block">
                            <i class="fas fa-plus-circle"></i> Tambah jadwal pertama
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