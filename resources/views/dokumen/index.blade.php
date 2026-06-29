@extends('layouts.admin')

@section('title', 'Manajemen Dokumen PKL')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Manajemen Dokumen PKL</h1>
    <p class="text-gray-600">Kelola arsip surat, laporan, dan dokumen PKL</p>
</div>

<div class="mb-4">
    <a href="{{ route('dokumen.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
        <i class="fas fa-upload"></i> Upload Dokumen
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Dokumen</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($dokumen as $d)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-file-alt text-blue-500"></i>
                        <span class="font-medium text-gray-900">{{ $d->nama_dokumen }}</span>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">{{ $d->jenis_dokumen }}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $d->created_at->format('d/m/Y H:i') }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    <a href="{{ route('dokumen.download', $d->id_dokumen) }}" class="text-green-600 hover:text-green-900 mr-3">
                        <i class="fas fa-download"></i> Download
                    </a>
                    <form action="{{ route('dokumen.destroy', $d->id_dokumen) }}" method="POST" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Yakin hapus dokumen ini?')">
                            <i class="fas fa-trash-alt"></i> Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                    <i class="fas fa-folder-open text-4xl mb-2 block"></i>
                    <p>Belum ada dokumen</p>
                    <a href="{{ route('dokumen.create') }}" class="text-blue-500 hover:underline mt-2 inline-block">
                        <i class="fas fa-upload"></i> Upload dokumen pertama
                    </a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    <a href="{{ url('/dashboard-koordinator') }}" class="text-gray-500 hover:text-gray-700">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>
@endsection