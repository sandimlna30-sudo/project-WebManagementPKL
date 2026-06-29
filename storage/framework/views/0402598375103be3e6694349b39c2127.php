

<?php $__env->startSection('title', 'Rekap Jurnal'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-book text-blue-500 mr-2"></i> Rekap Jurnal Siswa PKL
    </h1>
    <p class="text-gray-600">Memantau konsistensi pengisian jurnal harian siswa</p>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Siswa</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kegiatan</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hasil</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php $__empty_1 = true; $__currentLoopData = $jurnal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                        <?php echo e(\Carbon\Carbon::parse($j->tanggal)->format('d/m/Y')); ?>

                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-user-circle text-gray-400"></i>
                            <span class="font-medium text-gray-900"><?php echo e($j->siswa->pengguna->nama ?? '-'); ?></span>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-sm text-gray-600 max-w-xs"><?php echo e(Str::limit($j->kegiatan, 60)); ?></div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-sm text-gray-600 max-w-xs"><?php echo e(Str::limit($j->hasil_kegiatan, 50) ?? '-'); ?></div>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <?php if($j->status_verifikasi == 'disetujui'): ?>
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                <i class="fas fa-check-circle"></i> Disetujui
                            </span>
                        <?php elseif($j->status_verifikasi == 'ditolak'): ?>
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                                <i class="fas fa-times-circle"></i> Ditolak
                            </span>
                        <?php else: ?>
                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                                <i class="fas fa-clock"></i> Pending
                            </span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="px-4 py-10 text-center text-gray-500">
                        <i class="fas fa-book text-4xl mb-2 block"></i>
                        <p>Belum ada data jurnal</p>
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
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\manajemen-pkl\resources\views/guru/rekap_jurnal.blade.php ENDPATH**/ ?>