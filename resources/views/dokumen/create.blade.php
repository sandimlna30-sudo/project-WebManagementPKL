@extends('layouts.admin')

@section('title', 'Upload Dokumen')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-upload text-blue-500 mr-2"></i> Upload Dokumen Baru
        </h1>
        <p class="text-gray-600">Upload surat, laporan, atau dokumen PKL lainnya</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <form method="POST" action="{{ route('dokumen.store') }}" enctype="multipart/form-data">
            @csrf

            <!-- Nama Dokumen -->
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-file-alt text-blue-500 mr-1"></i> Nama Dokumen <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_dokumen" value="{{ old('nama_dokumen') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Contoh: Surat Permohonan PKL" required>
                @error('nama_dokumen')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jenis Dokumen -->
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-tag text-blue-500 mr-1"></i> Jenis Dokumen <span class="text-red-500">*</span>
                </label>
                <select name="jenis_dokumen" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    <option value="">Pilih Jenis Dokumen</option>
                    <option value="Surat Masuk" {{ old('jenis_dokumen') == 'Surat Masuk' ? 'selected' : '' }}>Surat Masuk</option>
                    <option value="Surat Keluar" {{ old('jenis_dokumen') == 'Surat Keluar' ? 'selected' : '' }}>Surat Keluar</option>
                    <option value="Laporan PKL" {{ old('jenis_dokumen') == 'Laporan PKL' ? 'selected' : '' }}>Laporan PKL</option>
                    <option value="Sertifikat" {{ old('jenis_dokumen') == 'Sertifikat' ? 'selected' : '' }}>Sertifikat</option>
                    <option value="Administrasi" {{ old('jenis_dokumen') == 'Administrasi' ? 'selected' : '' }}>Administrasi</option>
                    <option value="Lainnya" {{ old('jenis_dokumen') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
                @error('jenis_dokumen')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- File Upload -->
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-paperclip text-blue-500 mr-1"></i> File Dokumen <span class="text-red-500">*</span>
                </label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-500 transition cursor-pointer" id="uploadArea">
                    <input type="file" name="file" id="fileInput" class="hidden" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
                    <div id="uploadContent">
                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2 block"></i>
                        <p class="text-gray-500">Klik atau drag & drop file di sini</p>
                        <p class="text-gray-400 text-sm mt-1">PDF, DOC, DOCX, XLS, XLSX, JPG, PNG (Max 5MB)</p>
                    </div>
                    <div id="filePreview" class="hidden">
                        <i class="fas fa-file-pdf text-3xl text-red-500 mb-2 block"></i>
                        <p id="fileName" class="text-gray-700 font-medium"></p>
                        <button type="button" id="changeFile" class="text-blue-500 text-sm mt-2 hover:underline">Ganti file</button>
                    </div>
                </div>
                @error('file')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Keterangan -->
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-sticky-note text-blue-500 mr-1"></i> Keterangan (Opsional)
                </label>
                <textarea name="keterangan" rows="3" 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                          placeholder="Deskripsi singkat tentang dokumen ini...">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol -->
            <div class="flex gap-3">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-upload"></i> Upload Sekarang
                </button>
                <a href="{{ route('dokumen.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    // Drag & Drop and File Preview
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('fileInput');
    const uploadContent = document.getElementById('uploadContent');
    const filePreview = document.getElementById('filePreview');
    const fileName = document.getElementById('fileName');
    const changeFile = document.getElementById('changeFile');

    // Klik area upload
    uploadArea.addEventListener('click', () => {
        fileInput.click();
    });

    // Preview file
    fileInput.addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            fileName.textContent = file.name;
            uploadContent.classList.add('hidden');
            filePreview.classList.remove('hidden');
        }
    });

    // Ganti file
    changeFile.addEventListener('click', (e) => {
        e.stopPropagation();
        fileInput.value = '';
        uploadContent.classList.remove('hidden');
        filePreview.classList.add('hidden');
    });

    // Drag & Drop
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
            fileInput.files = e.dataTransfer.files;
            fileName.textContent = file.name;
            uploadContent.classList.add('hidden');
            filePreview.classList.remove('hidden');
        }
    });
</script>

<style>
    #uploadArea {
        transition: all 0.2s ease;
    }
</style>
@endsection