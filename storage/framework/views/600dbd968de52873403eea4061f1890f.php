<?php $__env->startSection('title', 'About | Profil Pengembang'); ?>
<?php $__env->startPush('styles'); ?>
<style>
.about-wrap{max-width:760px;margin:8px auto}.eyebrow{color:#087fa5;font-size:12px;font-weight:700;letter-spacing:1.4px;text-transform:uppercase}
.about-wrap h1{font-size:30px;margin:5px 0 8px}.about-lead{color:#526273;margin-bottom:22px}
.about-card{display:flex;gap:22px;align-items:center;background:#f1f8fb;border:1px solid #d5edf5;border-left:6px solid #4dd0f1;border-radius:12px;padding:26px}
.avatar{width:104px;height:104px;flex:0 0 104px;border-radius:50%;display:grid;place-items:center;background:#c9edf7;color:#087fa5;font-size:34px;font-weight:700}
.about-card h2{font-size:22px;margin-bottom:2px}.about-class{color:#087fa5;font-weight:700;font-size:13px}.about-desc{margin-top:18px;color:#394b59;line-height:1.8;white-space:pre-line}
.about-note{margin-top:18px;padding:14px 16px;background:#f8fafc;border-radius:8px;color:#526273;font-size:13px}
@media(max-width:520px){.about-card{flex-direction:column;text-align:center}.about-wrap h1{font-size:25px}}
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<div class="about-wrap"><div class="eyebrow">Tentang Website</div><h1><?php echo e($about->nama_aplikasi); ?></h1>
<p class="about-lead">Media informasi jurusan Pengembangan Perangkat Lunak dan Gim (PPLG).</p>
<section class="about-card"><div class="avatar"><?php echo e(strtoupper(substr($about->nama_pembuat ?: 'P',0,1))); ?></div><div><h2><?php echo e($about->nama_pembuat); ?></h2><div class="about-class"><?php echo e($about->kelas ?: 'Pengembang'); ?></div><p class="about-desc"><?php echo e($about->deskripsi); ?></p></div></section>
<p class="about-note">Website ini menyediakan informasi jurusan dan daftar guru PPLG. Informasi profil pada halaman ini hanya dapat diperbarui oleh administrator.</p></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Dini-laravel\resources\views/about/show.blade.php ENDPATH**/ ?>