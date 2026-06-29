@extends('layouts.admin')

@section('title', 'Manajemen User')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-users text-blue-500 mr-2"></i> Manajemen User
    </h1>
    <p class="text-gray-600">Kelola akun pembimbing dan guru PKL</p>
</div>

<div class="mb-4">
    <a href="{{ route('user-management.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
        <i class="fas fa-plus-circle"></i> Tambah User
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Telp</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($users as $u)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-user-circle text-gray-400"></i>
                            <span class="font-medium text-gray-900">{{ $u->nama }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $u->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($u->role == 'guru')
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                <i class="fas fa-chalkboard-teacher"></i> Guru
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                                <i class="fas fa-briefcase"></i> Pembimbing
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $u->no_telp ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('user-management.edit', $u->id_pengguna) }}" 
                               class="text-yellow-600 hover:text-yellow-800 transition">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('user-management.destroy', $u->id_pengguna) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 transition" onclick="return confirm('Yakin hapus user ini?')">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                        <i class="fas fa-users-slash text-4xl mb-2 block"></i>
                        <p>Belum ada user (pembimbing/guru)</p>
                        <a href="{{ route('user-management.create') }}" class="text-blue-500 hover:underline mt-2 inline-block">
                            <i class="fas fa-plus-circle"></i> Tambah user pertama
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