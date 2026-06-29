<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sistem Manajemen PKL - <?php echo $__env->yieldContent('title'); ?></title>
    <link rel="icon" type="image/x-icon" href="<?php echo e(asset('favicon.png')); ?>">

    
    <script src="https://cdn.tailwindcss.com"></script>

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        .sidebar {
            transition: all 0.3s ease;
        }
        .sidebar.collapsed {
            width: 80px;
        }
        .sidebar.collapsed .sidebar-text {
            display: none;
        }
        .sidebar.collapsed .sidebar-icon {
            margin-right: 0;
        }
        .main-content {
            transition: margin-left 0.3s ease;
        }
        .sidebar.collapsed + .main-content {
            margin-left: 80px;
        }
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                z-index: 50;
                transform: translateX(-100%);
            }
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-gray-100">
    
    
    <aside id="sidebar" class="sidebar fixed left-0 top-0 h-full w-64 bg-[#2c3e50] text-white shadow-lg z-40 transition-all duration-300 overflow-y-auto">
        <div class="p-5 border-b border-gray-700">
            <div class="flex items-center gap-5">
                <h1 class="sidebar-text font-semibold text-lg">AKTARA</h1>
            </div>
            <p class="sidebar-text text-xs text-gray-400 mt-1">PT Akara Natura Nusantara</p>
        </div>

        <nav class="mt-5 flex-1 overflow-y-auto">
            <?php
                $role = Auth::user()->role;
                $menus = [];

                if($role == 'koordinator') {
                    $menus = [
                        ['url' => '/dashboard-koordinator', 'label' => 'Dashboard'],
                        ['url' => '/siswa', 'label' => 'Data Peserta PKL'],
                        ['url' => '/absensi-koordinator', 'label' => 'Absensi'],
                        ['url' => '/jurnal-pembimbing', 'label' => 'Jurnal'],
                        ['url' => '/tugas-koordinator', 'label' => 'Data Tugas'],
                        ['url' => '/laporan-koordinator', 'label' => 'Data Laporan'],
                        ['url' => '/dokumen', 'label' => 'Dokumen'],
                        ['url' => '/administrasi', 'label' => 'Administrasi'],
                        ['url' => '/jadwal', 'label' => 'Jadwal'],
                        ['url' => '/user-management', 'label' => 'Manajemen User'],
                    ];
                } elseif ($role == 'pembimbing') {
                    $menus = [
                        ['url' => '/dashboard', 'label' => 'Dashboard'],
                        ['url' => '/absensi-pembimbing', 'label' => 'Validasi Absensi'],
                        ['url' => '/jurnal-pembimbing', 'label' => 'Verifikasi Jurnal'],
                        ['url' => '/tugas-pembimbing', 'label' => 'Kelola Tugas'],
                        ['url' => '/laporan', 'label' => 'Laporan Perkembangan'],
                    ];
                } elseif($role == 'guru') {
                    $menus = [
                        ['url' => '/dashboard-guru', 'label' => 'Dashboard'],
                        ['url' => '/laporan-guru', 'label' => 'Laporan Perkembangan'],
                        ['url' => '/rekap-absensi', 'label' => 'Rekap Absensi'],
                        ['url' => '/rekap-jurnal', 'label' => 'Rekap Jurnal'],
                        ['url' => '/progres-tugas', 'label' => 'Progres Tugas'],
                        ['url' => '/komentar', 'label' => 'Komentar'],
                    ];
                } elseif($role == 'siswa') {
                    $menus = [
                        ['url' => '/dashboard-siswa', 'label' => 'Dashboard'],
                        ['url' => '/absensi/create', 'label' => 'Absensi'],
                        ['url' => '/jurnal', 'label' => 'Jurnal'],
                        ['url' => '/tugas-siswa', 'label' => 'Tugas'],
                        ['url' => '/jadwal-siswa', 'label' => 'Jadwal'],
                    ];
                }
            ?>

            <ul>
                <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="mb-1">
                        <a href="<?php echo e(url($menu['url'])); ?>" class="flex items-center px-5 py-3 hover:bg-[#1a252f] transition <?php echo e(request()->is(trim($menu['url'], '/') . '*') ? 'bg-[#1a252f] border-l-4 border-blue-400' : ''); ?>">
                            <span class="sidebar-text"><?php echo e($menu['label']); ?></span>
                        </a>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </nav>

        <div class="p-4 border-t border-gray-700 mt-auto">
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="flex items-center w-full px-3 py-2 text-gray-300 hover:text-white hover:bg-red-600 rounded-lg transition">
                    <span class="sidebar-text ml-3">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    
    <button id="toggleSidebar" class="fixed bottom-5 left-5 z-50 bg-[#2c3e50] text-white p-3 rounded-full shadow-lg md:hidden">
        <i class="fas fa-bars"></i>
    </button>

    
    <main id="mainContent" class="main-content min-h-screen transition-all duration-300" style="margin-left: 256px;">
        <div class="p-6">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

    <script>
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('toggleSidebar');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('mobile-open');
        });

        // Tutup sidebar saat klik di luar (mobile)
        document.addEventListener('click', function(event) {
            if (window.innerWidth < 768) {
                if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
                    sidebar.classList.remove('mobile-open');
                }
            }
        });
    </script>
</body>
</html><?php /**PATH C:\laragon\www\manajemen-pkl\resources\views/layouts/admin.blade.php ENDPATH**/ ?>