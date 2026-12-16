

<?php $__env->startSection('title', 'Dashboard PPLG'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    h1.page-title {
        font-size: 32px;
        font-weight: 500;
        color: #111111;
        margin-bottom: 4px;
    }
    .subtitle {
        font-size: 13px;
        color: #222222;
        margin-bottom: 18px;
    }
    .hero-banner {
        background-color: #53d2f2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 18px 24px;
        gap: 20px;
        margin-bottom: 24px;
    }
    .hero-text h2 {
        font-size: 16px;
        font-weight: 500;
        line-height: 1.4;
        margin-bottom: 14px;
    }
    .hero-text p {
        font-size: 13px;
        line-height: 1.45;
        max-width: 240px;
    }
    .hero-illustration {
        background-color: #dbeafe;
        border-radius: 50%;
        padding: 18px 26px;
        text-align: center;
        flex-shrink: 0;
    }
    .hero-illustration .code-screen {
        background-color: #3b82f6;
        color: #ffffff;
        font-weight: bold;
        font-size: 22px;
        padding: 14px 22px;
        border-radius: 8px 8px 0 0;
        border: 3px solid #1e3a8a;
    }
    .hero-illustration .laptop-base {
        height: 8px;
        background-color: #1e3a8a;
        border-radius: 0 0 10px 10px;
        width: 115%;
        margin-left: -7.5%;
    }
    .info-fasilitas-grid {
        display: grid;
        grid-template-columns: 1.3fr 1fr;
        gap: 24px;
        margin-bottom: 12px;
    }
    .section-heading {
        font-size: 20px;
        font-weight: 500;
        margin-bottom: 10px;
    }
    .info-text {
        font-size: 13px;
        line-height: 1.5;
        color: #1f2937;
    }
    .fasilitas-item {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 14px;
        font-size: 13px;
    }
    .fasilitas-icon {
        width: 44px;
        height: 34px;
        border: 2px solid #1e3a8a;
        border-radius: 4px;
        background-color: #eff6ff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: bold;
        color: #1e3a8a;
        flex-shrink: 0;
    }
    .full-divider {
        height: 22px;
        background-color: #53d2f2;
        margin: 24px -32px;
    }
    .search-box {
        display: flex;
        align-items: center;
        border: 1px solid #9ca3af;
        border-radius: 999px;
        padding: 8px 16px;
        max-width: 300px;
        margin: 16px auto 22px;
        background-color: #ffffff;
    }
    .search-box input {
        border: none;
        outline: none;
        width: 100%;
        font-size: 13px;
        margin-left: 8px;
    }
    .guru-table {
        width: 100%;
        max-width: 560px;
        border-collapse: collapse;
        margin: 0 auto;
        font-size: 13px;
    }
    .guru-table thead th {
        background-color: #53d2f2;
        padding: 8px 12px;
        text-align: center;
        font-weight: 500;
    }
    .guru-table thead th:first-child {
        text-align: left;
    }
    .guru-table tbody tr {
        background-color: #d1d5db;
        border-bottom: 1px solid #e5e7eb;
    }
    .guru-table tbody td {
        padding: 8px 12px;
        text-align: center;
    }
    .guru-table tbody td:first-child {
        text-align: left;
    }
    .name-highlight {
        background-color: #4dd0f1;
        padding: 2px 6px;
        display: inline-block;
    }
    @media (max-width: 700px) {
        .hero-banner, .info-fasilitas-grid {
            grid-template-columns: 1fr;
            flex-direction: column;
            align-items: flex-start;
        }
        .full-divider {
            margin: 24px -18px;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <section id="dashboard">
        <h1 class="page-title">Dashboard</h1>
        <p class="subtitle">Selamat datang di jurusan PPLG!</p>

        <div class="hero-banner">
            <div class="hero-text">
                <h2>
                    PPLG<br>
                    Pengembangan perangkat lunak dan gim
                </h2>
                <p>
                    Jurusan yang fokus pada pemrograman,pengembangan aplikasi,dan teknologi digital
                </p>
            </div>
            <div class="hero-illustration">
                <div class="code-screen">&lt;/&gt;</div>
                <div class="laptop-base"></div>
            </div>
        </div>

        <div class="info-fasilitas-grid">
            <div>
                <h2 class="section-heading">Informasi jurusan</h2>
                <p class="info-text">
                    PPLG (Pengembangan Perangkat Lunak dan Gim) adalah jurusan yang mempelajari pembuatan perangkat lunak, website, aplikasi, dan game. Siswa akan belajar pemrograman, desain aplikasi, pengelolaan basis data, serta teknologi digital.
                </p>
            </div>
            <div>
                <h2 class="section-heading">Fasilitas</h2>
                <div class="fasilitas-item">
                    <div class="fasilitas-icon">PC</div>
                    <span>Laboratorium komputer</span>
                </div>
                <div class="fasilitas-item">
                    <div class="fasilitas-icon">LAB</div>
                    <span>Ruang praktik</span>
                </div>
                <div class="fasilitas-item">
                    <div class="fasilitas-icon">WiFi</div>
                    <span>Jaringan wifi</span>
                </div>
            </div>
        </div>
    </section>

    <div class="full-divider"></div>

    <section id="data-guru">
        <h2 class="section-heading" style="font-size:28px; margin-bottom:2px;">Data Guru</h2>
        <p class="subtitle">Daftar guru jurusan PPLG</p>

        <form action="<?php echo e(route('home')); ?>#data-guru" method="GET" class="search-box">
            <span>🔍</span>
            <input
                type="text"
                name="search"
                value="<?php echo e($search ?? ''); ?>"
                placeholder="Cari nama guru..."
                aria-label="Cari nama guru"
            >
        </form>

        <table class="guru-table">
            <thead>
                <tr>
                    <th>Nama guru</th>
                    <th>Matapelajaran</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><span class="name-highlight"><?php echo e($guru->nama_guru); ?></span></td>
                        <td><?php echo e($guru->mata_pelajaran); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="2">Data guru tidak ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Dini-laravel\resources\views/pengunjung/index.blade.php ENDPATH**/ ?>