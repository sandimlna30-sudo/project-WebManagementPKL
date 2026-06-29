@extends('layouts.admin')

@section('title', 'Absensi Harian PKL')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-camera text-blue-500 mr-2"></i> Absensi Harian PKL
        </h1>
        <p class="text-gray-600">PT Akara Natura Nusantara</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <!-- Info Tanggal -->
        <div class="bg-blue-50 rounded-lg p-3 mb-5 text-center">
            <span class="text-sm font-medium text-blue-700">
                <i class="fas fa-calendar-alt mr-2"></i> {{ date('l, d F Y') }}
            </span>
        </div>

        <!-- Alert -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form id="absensiForm" method="POST" action="{{ route('absensi.store') }}" enctype="multipart/form-data">
            @csrf

            <!-- Jenis Absensi -->
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-3">
                    <i class="fas fa-flag text-blue-500 mr-1"></i> Jenis Absensi <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-2 gap-3">
                    <button type="button" id="btnDatang" onclick="setJenis('datang')" 
                            class="py-3 px-4 rounded-lg border-2 border-gray-300 hover:border-blue-500 transition text-center font-medium">
                        Absen Datang
                    </button>
                    <button type="button" id="btnPulang" onclick="setJenis('pulang')" 
                            class="py-3 px-4 rounded-lg border-2 border-gray-300 hover:border-blue-500 transition text-center font-medium">
                        Absen Pulang
                    </button>
                </div>
                <input type="hidden" name="jenis_absen" id="jenis_absen" required>
                @error('jenis_absen')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Upload Foto -->
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-camera text-blue-500 mr-1"></i> Foto Selfie <span class="text-red-500">*</span>
                </label>
                <div id="uploadArea" class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-500 transition cursor-pointer">
                    <input type="file" name="foto" id="foto" class="hidden" accept="image/*" required>
                    <div id="uploadContent">
                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2 block"></i>
                        <p class="text-gray-500">Klik untuk mengambil foto selfie</p>
                        <p class="text-gray-400 text-sm mt-1">(wajib diisi)</p>
                    </div>
                    <div id="filePreview" class="hidden">
                        <img id="previewImage" class="max-h-48 mx-auto rounded-lg mb-2">
                        <p id="fileName" class="text-gray-700 font-medium"></p>
                        <button type="button" id="changeFile" class="text-blue-500 text-sm mt-2 hover:underline">Ganti foto</button>
                    </div>
                </div>
                @error('foto')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Lokasi -->
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-map-marker-alt text-blue-500 mr-1"></i> Lokasi Absensi <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="text" name="lokasi" id="lokasi" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Lokasi anda saat absen" required>
                    <button type="button" onclick="getLocation()" 
                            class="absolute right-2 top-1/2 -translate-y-1/2 bg-blue-500 hover:bg-blue-600 text-white text-sm px-3 py-1 rounded-lg transition">
                        <i class="fas fa-crosshairs"></i>
                    </button>
                </div>
                @error('lokasi')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jam -->
            <div class="bg-gray-50 rounded-lg p-3 mb-5 text-center">
                <span class="text-sm text-gray-600">
                    <i class="fas fa-clock text-blue-500 mr-2"></i>
                    Waktu: <span id="jam_sekarang" class="font-mono font-semibold"></span>
                </span>
            </div>

            <!-- Submit -->
            <button type="submit" id="submitBtn" 
                    class="w-full bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-lg shadow transition font-semibold flex items-center justify-center gap-2">
                <i class="fas fa-check-circle"></i> Submit Absensi
            </button>
        </form>

        <div class="mt-4 text-center">
            <a href="{{ route('dashboard.siswa') }}" class="text-gray-500 hover:text-gray-700 inline-flex items-center gap-1">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>

<script>
    // ============ JAM ============
    function updateJam() {
        const now = new Date();
        document.getElementById('jam_sekarang').innerHTML = now.toLocaleTimeString('id-ID');
    }
    updateJam();
    setInterval(updateJam, 1000);

    // ============ JENIS ABSENSI ============
    let selectedJenis = '';

    function setJenis(jenis) {
        selectedJenis = jenis;
        document.getElementById('jenis_absen').value = jenis;
        
        const btnDatang = document.getElementById('btnDatang');
        const btnPulang = document.getElementById('btnPulang');
        
        btnDatang.classList.remove('border-blue-500', 'bg-blue-50', 'ring-2', 'ring-blue-200');
        btnPulang.classList.remove('border-blue-500', 'bg-blue-50', 'ring-2', 'ring-blue-200');
        
        if (jenis === 'datang') {
            btnDatang.classList.add('border-blue-500', 'bg-blue-50', 'ring-2', 'ring-blue-200');
        } else {
            btnPulang.classList.add('border-blue-500', 'bg-blue-50', 'ring-2', 'ring-blue-200');
        }
    }

    // ============ UPLOAD FOTO ============
    const uploadArea = document.getElementById('uploadArea');
    const fotoInput = document.getElementById('foto');
    const uploadContent = document.getElementById('uploadContent');
    const filePreview = document.getElementById('filePreview');
    const previewImage = document.getElementById('previewImage');
    const fileName = document.getElementById('fileName');
    const changeFile = document.getElementById('changeFile');

    uploadArea.addEventListener('click', () => fotoInput.click());

    fotoInput.addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            const reader = new FileReader();
            reader.onload = function(event) {
                previewImage.src = event.target.result;
            };
            reader.readAsDataURL(file);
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
            const reader = new FileReader();
            reader.onload = function(event) {
                previewImage.src = event.target.result;
            };
            reader.readAsDataURL(file);
            fileName.textContent = file.name;
            uploadContent.classList.add('hidden');
            filePreview.classList.remove('hidden');
        }
    });

    // ============ LOKASI ============
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude.toFixed(6);
                    const lng = position.coords.longitude.toFixed(6);
                    document.getElementById('lokasi').value = 'Lat: ' + lat + ', Lng: ' + lng;
                },
                function() {
                    alert('Gagal mengambil lokasi. Silakan isi manual.');
                }
            );
        } else {
            alert('Browser tidak mendukung geolokasi. Silakan isi manual.');
        }
    }

    // ============ VALIDASI SUBMIT ============
    document.getElementById('absensiForm').addEventListener('submit', function(e) {
        if (!selectedJenis) {
            e.preventDefault();
            alert('Silakan pilih jenis absensi (Datang atau Pulang)!');
            return false;
        }
        if (!fotoInput.files || !fotoInput.files[0]) {
            e.preventDefault();
            alert('Silakan upload foto selfie!');
            return false;
        }
    });

    // Auto get location on load
    setTimeout(getLocation, 500);
</script>
@endsection