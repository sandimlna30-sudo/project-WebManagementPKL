

<?php $__env->startSection('title', 'Dashboard Guru'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-chart-line text-blue-500 mr-2"></i> Dashboard Guru
    </h1>
    <p class="text-gray-600">Selamat datang, <?php echo e(Auth::user()->nama); ?>!</p>
</div>

<div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg mb-6">
    <p class="text-gray-700">Pantau perkembangan kegiatan PKL siswa di PT Akara Natura Nusantara.</p>
</div>

<!-- Statistik Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-white rounded-xl shadow-md p-5 border-l-4 border-blue-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Total Peserta PKL</p>
                <p class="text-2xl font-bold text-gray-800"><?php echo e($totalSiswa ?? 0); ?></p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-md p-5 border-l-4 border-green-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Siswa Aktif</p>
                <p class="text-2xl font-bold text-gray-800"><?php echo e($siswaAktif ?? 0); ?></p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-md p-5 border-l-4 border-yellow-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Absensi Hari Ini</p>
                <p class="text-2xl font-bold text-gray-800"><?php echo e($absensiHariIni ?? 0); ?></p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-md p-5 border-l-4 border-purple-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Jurnal Hari Ini</p>
                <p class="text-2xl font-bold text-gray-800"><?php echo e($jurnalHariIni ?? 0); ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Menu Cepat dan Grafik -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Menu Cepat -->
    <div class="bg-white rounded-xl shadow-md p-5">
        <h3 class="font-semibold text-gray-800 mb-4">
            <i class="fas fa-rocket text-blue-500 mr-2"></i> Menu Cepat
        </h3>
        <div class="space-y-2">
            <a href="<?php echo e(route('laporan.guru')); ?>" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition">
                <i class="fas fa-file-alt text-blue-500 w-5"></i>
                <span class="text-gray-700">Laporan Perkembangan</span>
                <i class="fas fa-chevron-right text-gray-400 ml-auto"></i>
            </a>
            <a href="<?php echo e(route('rekap.absensi')); ?>" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition">
                <i class="fas fa-camera text-green-500 w-5"></i>
                <span class="text-gray-700">Rekap Absensi</span>
                <i class="fas fa-chevron-right text-gray-400 ml-auto"></i>
            </a>
            <a href="<?php echo e(route('rekap.jurnal')); ?>" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition">
                <i class="fas fa-book text-yellow-500 w-5"></i>
                <span class="text-gray-700">Rekap Jurnal</span>
                <i class="fas fa-chevron-right text-gray-400 ml-auto"></i>
            </a>
            <a href="<?php echo e(route('progres.tugas')); ?>" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition">
                <i class="fas fa-tasks text-purple-500 w-5"></i>
                <span class="text-gray-700">Progres Tugas</span>
                <i class="fas fa-chevron-right text-gray-400 ml-auto"></i>
            </a>
            <a href="<?php echo e(route('komentar')); ?>" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition">
                <i class="fas fa-comment text-red-500 w-5"></i>
                <span class="text-gray-700">Komentar</span>
                <i class="fas fa-chevron-right text-gray-400 ml-auto"></i>
            </a>
        </div>
    </div>

    <!-- Laporan Terbaru -->
    <div class="bg-white rounded-xl shadow-md p-5">
        <h3 class="font-semibold text-gray-800 mb-4">
            <i class="fas fa-file-alt text-blue-500 mr-2"></i> Laporan Perkembangan Terbaru
        </h3>
        <?php if(isset($laporan) && count($laporan) > 0): ?>
            <div class="space-y-3">
                <?php $__currentLoopData = $laporan->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-800"><?php echo e($l->siswa->pengguna->nama ?? '-'); ?></p>
                        <p class="text-xs text-gray-500"><?php echo e($l->periode_laporan); ?> - <?php echo e(\Carbon\Carbon::parse($l->tgl_laporan)->format('d/m/Y')); ?></p>
                    </div>
                    <div class="flex items-center gap-2">
                        <?php if($l->nilai_kinerja): ?>
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800"><?php echo e($l->nilai_kinerja); ?></span>
                        <?php endif; ?>
                        <a href="<?php echo e(route('laporan.show', $l->id_laporan)); ?>" class="text-blue-500 hover:text-blue-700">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <p class="text-gray-500 text-center py-4">Belum ada laporan</p>
        <?php endif; ?>
    </div>
</div>

<!-- Grafik -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Grafik Absensi -->
    <div class="bg-white rounded-xl shadow-md p-5">
        <h3 class="font-semibold text-gray-800 mb-4">
            <i class="fas fa-chart-bar text-blue-500 mr-2"></i> Grafik Absensi 7 Hari
        </h3>
        <div class="flex items-end justify-between h-32 gap-2">
            <?php if(isset($chartAbsensi) && count($chartAbsensi) > 0): ?>
                <?php $__currentLoopData = $chartAbsensi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex flex-col items-center flex-1">
                    <div class="w-full bg-blue-200 rounded-t" style="height: <?php echo e(min(($data['hadir'] / max($chartAbsensi[0]['hadir'], 1)) * 100, 100)); ?>px;"></div>
                    <span class="text-xs text-gray-500 mt-1"><?php echo e($data['tanggal']); ?></span>
                    <span class="text-xs text-gray-400"><?php echo e($data['hadir']); ?></span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <p class="text-gray-400 text-sm">Belum ada data</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Grafik Jurnal -->
    <div class="bg-white rounded-xl shadow-md p-5">
        <h3 class="font-semibold text-gray-800 mb-4">
            <i class="fas fa-chart-bar text-green-500 mr-2"></i> Grafik Jurnal 7 Hari
        </h3>
        <div class="flex items-end justify-between h-32 gap-2">
            <?php if(isset($chartJurnal) && count($chartJurnal) > 0): ?>
                <?php $__currentLoopData = $chartJurnal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex flex-col items-center flex-1">
                    <div class="w-full bg-green-200 rounded-t" style="height: <?php echo e(min(($data['jurnal'] / max($chartJurnal[0]['jurnal'], 1)) * 100, 100)); ?>px;"></div>
                    <span class="text-xs text-gray-500 mt-1"><?php echo e($data['tanggal']); ?></span>
                    <span class="text-xs text-gray-400"><?php echo e($data['jurnal']); ?></span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <p class="text-gray-400 text-sm">Belum ada data</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\manajemen-pkl\resources\views/dashboard_guru.blade.php ENDPATH**/ ?>