

<?php $__env->startSection('title', 'Rekap Absensi'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-camera text-blue-500 mr-2"></i> Rekap Absensi Siswa PKL
    </h1>
    <p class="text-gray-600">Memantau kehadiran siswa selama PKL</p>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Siswa</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam Masuk</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam Pulang</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php $__empty_1 = true; $__currentLoopData = $absensi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                        <?php echo e(\Carbon\Carbon::parse($a->tanggal)->format('d/m/Y')); ?>

                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="font-medium text-gray-900"><?php echo e($a->siswa->pengguna->nama ?? '-'); ?></span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500"><?php echo e($a->jam_masuk ?? '-'); ?></td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500"><?php echo e($a->jam_pulang ?? '-'); ?></td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <?php if($a->status_validasi == 'disetujui'): ?>
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">✅ Valid</span>
                        <?php elseif($a->status_validasi == 'ditolak'): ?>
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">❌ Ditolak</span>
                        <?php else: ?>
                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">⏳ Pending</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="px-4 py-10 text-center text-gray-500">
                        <i class="fas fa-camera text-4xl mb-2 block"></i>
                        <p>Belum ada data absensi</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    <a href="<?php echo e(route('dashboard.guru')); ?>" class="text-gray-500 hover:text-gray-700 inline-flex items-center gap-1">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\manajemen-pkl\resources\views/guru/rekap_absensi.blade.php ENDPATH**/ ?>