@extends('layouts.admin')

@section('title', 'Daftar Tugas PKL')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-tasks text-blue-500 mr-2"></i> Daftar Tugas PKL
    </h1>
    <p class="text-gray-600">Lihat dan update progres tugas yang diberikan</p>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Tugas</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deadline</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($tugas as $t)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-file-alt text-blue-500"></i>
                            <span class="font-medium text-gray-900">{{ $t->judul_tugas }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-sm text-gray-600 max-w-xs">
                            {{ Str::limit($t->deskripsi, 60) ?? '-' }}
                        </div>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="text-sm {{ $t->deadline < date('Y-m-d') && $t->status_tugas != 'selesai' ? 'text-red-500 font-semibold' : 'text-gray-600' }}">
                            {{ \Carbon\Carbon::parse($t->deadline)->format('d/m/Y') }}
                            @if($t->deadline < date('Y-m-d') && $t->status_tugas != 'selesai')
                                <span class="text-xs text-red-500 ml-1">(Terlambat)</span>
                            @endif
                        </span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        @if($t->status_tugas == 'pending')
                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                                <i class="fas fa-clock"></i> Pending
                            </span>
                        @elseif($t->status_tugas == 'proses')
                            <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                                <i class="fas fa-spinner"></i> Proses
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                <i class="fas fa-check-circle"></i> Selesai
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <form action="{{ route('tugas.updateStatus', $t->id_tugas) }}" method="POST" class="inline-block">
                            @csrf
                            @method('PUT')
                            <select name="status_tugas" onchange="this.form.submit()" 
                                    class="text-sm border border-gray-300 rounded-lg px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="pending" {{ $t->status_tugas == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="proses" {{ $t->status_tugas == 'proses' ? 'selected' : '' }}>Proses</option>
                                <option value="selesai" {{ $t->status_tugas == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-10 text-center text-gray-500">
                        <i class="fas fa-tasks text-4xl mb-2 block"></i>
                        <p>Belum ada tugas yang diberikan</p>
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

<style>
    /* Animasi hover pada row */
    .hover\:bg-gray-50:hover {
        background-color: #f9fafb;
    }
</style>
@endsection