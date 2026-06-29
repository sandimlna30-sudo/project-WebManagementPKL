@extends('layouts.admin')

@section('title', 'Tambah Absensi Manual')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-plus-circle text-blue-500 mr-2"></i> Tambah Absensi Manual
        </h1>
        <p class="text-gray-600">Menambah data absensi siswa secara manual (untuk backup)</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <form method="POST" action="{{ route('absensi.koordinator.store') }}" enctype="multipart/form-data">
            @csrf

            <!-- Pilih Siswa -->
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-user text-blue-500 mr-1"></i> Pilih Siswa <span class="text-red-500">*</span>
                </label>
                <select name="id_siswa" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswaList as $s)
                        <option value="{{ $s->id_siswa }}" {{ old('id_siswa') == $s->id_siswa ? 'selected' : '' }}>
                            {{ $s->pengguna->nama }} ({{ $s->asal_sekolah ?? '-' }})
                        </option>
                    @endforeach
                </select>
                @error('id_siswa')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal -->
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-calendar-alt text-blue-500 mr-1"></i> Tanggal <span class="text-red-500">*</span>
                </label>
                <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                @error('tanggal')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jam (2 kolom) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-clock text-blue-500 mr-1"></i> Jam Masuk
                    </label>
                    <input type="time" name="jam_masuk" value="{{ old('jam_masuk') }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('jam_masuk')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-clock text-blue-500 mr-1"></i> Jam Pulang
                    </label>
                    <input type="time" name="jam_pulang" value="{{ old('jam_pulang') }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('jam_pulang')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Upload Foto -->
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-camera text-blue-500 mr-1"></i> Foto Selfie
                </label>
                <div id="uploadArea" class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-500 transition cursor-pointer">
                    <input type="file" name="foto" id="fotoInput" class="hidden" accept="image/*">
                    <div id="uploadContent">
                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2 block"></i>
                        <p class="text-gray-500">Klik untuk upload foto selfie</p>
                        <p class="text-gray-400 text-sm mt-1">JPG, PNG (Max 2MB)</p>
                    </div>
                    <div id="filePreview" class="hidden">
                        <i class="fas fa-file-image text-3xl text-blue-500 mb-2 block"></i>
                        <p id="fileName" class="text-gray-700 font-medium"></p>
                        <button type="button" id="changeFile" class="text-blue-500 text-sm mt-2 hover:underline">Ganti file</button>
                    </div>
                </div>
                @error('foto')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status Absen & Validasi (2 kolom) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-flag text-blue-500 mr-1"></i> Status Absen <span class="text-red-500">*</span>
                    </label>
                    <select name="status_absen" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        <option value="hadir" {{ old('status_absen') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="izin" {{ old('status_absen') == 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="sakit" {{ old('status_absen') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                        <option value="alpha" {{ old('status_absen') == 'alpha' ? 'selected' : '' }}>Alpha</option>
                    </select>
                    @error('status_absen')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i class="fas fa-check-circle text-blue-500 mr-1"></i> Status Validasi <span class="text-red-500">*</span>
                    </label>
                    <select name="status_validasi" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        <option value="pending" {{ old('status_validasi') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="disetujui" {{ old('status_validasi') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="ditolak" {{ old('status_validasi') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    @error('status_validasi')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Tombol -->
            <div class="flex gap-3 mt-6">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="{{ route('absensi.koordinator.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    const uploadArea = document.getElementById('uploadArea');
    const fotoInput = document.getElementById('fotoInput');
    const uploadContent = document.getElementById('uploadContent');
    const filePreview = document.getElementById('filePreview');
    const fileName = document.getElementById('fileName');
    const changeFile = document.getElementById('changeFile');

    uploadArea.addEventListener('click', () => fotoInput.click());

    fotoInput.addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            fileName.textContent = file.name;
            uploadContent.classList.add('hidden');
            filePreview.classList.remove('hidden');
        }
    });

    changeFile.addEventListener('click', (e) => {
        e.stopPropagation();
        fotoInput.value = '';
        uploadContent.classList.remove('hidden');
        filePreview.classList.add('hidden');
    });

    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('border-blue-500', 'bg-blue-50');
    });

    uploadArea.addEventListener('dragleave', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('border-blue-500', 'bg-blue-50');
    });

    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('border-blue-500', 'bg-blue-50');
        const file = e.dataTransfer.files[0];
        if (file) {
            fotoInput.files = e.dataTransfer.files;
            fileName.textContent = file.name;
            uploadContent.classList.add('hidden');
            filePreview.classList.remove('hidden');
        }
    });
</script>
@endsection