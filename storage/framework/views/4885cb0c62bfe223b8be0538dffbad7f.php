

<?php $__env->startSection('title', 'Komentar Guru'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-comment text-blue-500 mr-2"></i> Komentar & Catatan Guru
        </h1>
        <p class="text-gray-600">Berikan komentar dan catatan untuk siswa PKL</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <form method="POST" action="<?php echo e(route('komentar.store')); ?>">
            <?php echo csrf_field(); ?>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-user text-blue-500 mr-1"></i> Pilih Siswa <span class="text-red-500">*</span>
                </label>
                <select name="id_siswa" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="">-- Pilih Siswa --</option>
                    <?php $__currentLoopData = \App\Models\Siswa::with('pengguna')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s->id_siswa); ?>"><?php echo e($s->pengguna->nama ?? '-'); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-comment-dots text-blue-500 mr-1"></i> Komentar <span class="text-red-500">*</span>
                </label>
                <textarea name="komentar" rows="4" 
                          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                          placeholder="Tulis komentar atau catatan untuk siswa..."></textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-paper-plane"></i> Kirim Komentar
                </button>
                <a href="<?php echo e(route('dashboard.guru')); ?>" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\manajemen-pkl\resources\views/guru/komentar.blade.php ENDPATH**/ ?>