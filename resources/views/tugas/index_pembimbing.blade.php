@extends('layouts.admin')

@section('title', 'Kelola Tugas PKL')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-tasks text-blue-500 mr-2"></i> Kelola Tugas PKL
    </h1>
    <p class="text-gray-600">Memberikan tugas dan memantau progres siswa</p>
</div>

<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <div>
        <a href="{{ route('tugas.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
            <i class="fas fa-plus-circle"></i> Beri Tugas Baru
        </a>
    </div>
    <div id="batchActions" class="hidden flex items-center gap-3">
        <span id="selectedCount" class="text-sm text-gray-600">0 data dipilih</span>
        <button id="deleteAllBtn" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
            <i class="fas fa-trash-alt"></i> Hapus Terpilih
        </button>
    </div>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-center">
                        <input type="checkbox" id="selectAll" class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Siswa</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Tugas</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deadline</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($tugas as $t)
                <tr class="hover:bg-gray-50" data-id="{{ $t->id_tugas }}">
                    <td class="px-4 py-3 text-center">
                        <input type="checkbox" class="row-checkbox w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" value="{{ $t->id_tugas }}">
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                        {{ \Carbon\Carbon::parse($t->tgl_diberikan)->format('d/m/Y') }}
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-user-circle text-gray-400"></i>
                            <span class="font-medium text-gray-900 text-sm">{{ $t->siswa->pengguna->nama ?? '-' }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-sm font-medium text-gray-900">{{ $t->judul_tugas }}</div>
                        @if($t->deskripsi)
                            <div class="text-xs text-gray-500 mt-1 truncate max-w-xs">{{ Str::limit($t->deskripsi, 60) }}</div>
                        @endif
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
                        <div class="flex items-center gap-2">
                            <a href="{{ route('tugas.edit', $t->id_tugas) }}" 
                               class="text-yellow-600 hover:text-yellow-800 transition text-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('tugas.destroy', $t->id_tugas) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 transition text-sm" onclick="return confirm('Yakin hapus tugas ini?')">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-10 text-center text-gray-500">
                        <i class="fas fa-tasks text-4xl mb-2 block"></i>
                        <p>Belum ada tugas</p>
                        <a href="{{ route('tugas.create') }}" class="text-blue-500 hover:underline mt-2 inline-block">
                            <i class="fas fa-plus-circle"></i> Beri tugas pertama
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    <a href="{{ url('/dashboard') }}" class="text-gray-500 hover:text-gray-700 inline-flex items-center gap-1">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>

<!-- Form untuk hapus massal -->
<form id="deleteMultipleForm" action="{{ route('tugas.destroyMultiple') }}" method="POST" class="hidden">
    @csrf
    @method('DELETE')
    <input type="hidden" name="ids" id="deleteIds" value="">
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAll = document.getElementById('selectAll');
        const rowCheckboxes = document.querySelectorAll('.row-checkbox');
        const batchActions = document.getElementById('batchActions');
        const selectedCount = document.getElementById('selectedCount');
        const deleteAllBtn = document.getElementById('deleteAllBtn');
        const deleteForm = document.getElementById('deleteMultipleForm');
        const deleteIds = document.getElementById('deleteIds');

        function updateSelectedCount() {
            const checked = document.querySelectorAll('.row-checkbox:checked');
            const count = checked.length;
            
            if (count > 0) {
                batchActions.classList.remove('hidden');
                selectedCount.textContent = count + ' data dipilih';
            } else {
                batchActions.classList.add('hidden');
            }
        }

        // Select All
        selectAll.addEventListener('change', function() {
            rowCheckboxes.forEach(cb => cb.checked = this.checked);
            updateSelectedCount();
        });

        // Per checkbox
        rowCheckboxes.forEach(cb => {
            cb.addEventListener('change', function() {
                if (!this.checked) {
                    selectAll.checked = false;
                }
                // Cek apakah semua checkbox tercentang
                const allChecked = document.querySelectorAll('.row-checkbox:checked').length === rowCheckboxes.length;
                selectAll.checked = allChecked;
                updateSelectedCount();
            });
        });

        // Hapus Massal
        deleteAllBtn.addEventListener('click', function() {
            const checked = document.querySelectorAll('.row-checkbox:checked');
            if (checked.length === 0) {
                alert('Pilih data yang akan dihapus!');
                return;
            }
            
            const ids = Array.from(checked).map(cb => cb.value);
            const confirmMsg = 'Yakin hapus ' + ids.length + ' tugas yang dipilih?';
            
            if (confirm(confirmMsg)) {
                deleteIds.value = ids.join(',');
                deleteForm.submit();
            }
        });

        // Update count awal
        updateSelectedCount();
    });
</script>
@endsection