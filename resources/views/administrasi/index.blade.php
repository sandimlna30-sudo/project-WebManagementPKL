@extends('layouts.admin')

@section('title', 'Administrasi PKL')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Administrasi & Keuangan PKL</h1>
    <p class="text-gray-600">Kelola pembayaran dan administrasi peserta PKL</p>
</div>

<div class="mb-4">
    <a href="{{ route('administrasi.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
        <i class="fas fa-plus-circle"></i> Tambah Data
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pembayar</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Biaya</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($administrasi as $a)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($a->tanggal)->format('d/m/Y') }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="font-medium text-gray-900">{{ $a->nama_pembayar }}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">{{ $a->jenis_administrasi }}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="font-semibold text-gray-900">Rp {{ number_format($a->total_biaya, 0, ',', '.') }}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($a->status_pembayaran == 'lunas')
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                            <i class="fas fa-check-circle"></i> Lunas
                        </span>
                    @elseif($a->status_pembayaran == 'sebagian')
                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                            <i class="fas fa-clock"></i> Sebagian
                        </span>
                    @else
                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                            <i class="fas fa-times-circle"></i> Belum
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    <a href="{{ route('administrasi.edit', $a->id_administrasi) }}" class="text-yellow-600 hover:text-yellow-900 mr-3">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('administrasi.destroy', $a->id_administrasi) }}" method="POST" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Yakin hapus data ini?')">
                            <i class="fas fa-trash-alt"></i> Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                    <i class="fas fa-chart-line text-4xl mb-2 block"></i>
                    <p>Belum ada data administrasi</p>
                    <a href="{{ route('administrasi.create') }}" class="text-blue-500 hover:underline mt-2 inline-block">
                        <i class="fas fa-plus-circle"></i> Tambah data pertama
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