<?php $__env->startSection('title', 'Kelola About | Admin'); ?>
<?php $__env->startPush('styles'); ?>
<style>
.form-card{max-width:680px;margin:8px auto;background:#f7fbfd;border:1px solid #d8eaf0;border-radius:12px;padding:24px}
.form-card h1{font-size:26px;margin-bottom:5px}.form-card>p{color:#64748b;font-size:14px;margin-bottom:20px}
.field{margin-bottom:16px}.field label{display:block;font-size:14px;font-weight:700;margin-bottom:6px}.field input,.field textarea{width:100%;padding:11px 12px;border:1px solid #bdcbd3;border-radius:7px;background:#fff}.field textarea{min-height:140px;resize:vertical}
.btn{display:inline-block;padding:10px 16px;border:0;border-radius:7px;background:#20b8df;color:#073344;text-decoration:none;font-weight:700;cursor:pointer}.btn-secondary{background:#e2e8f0;color:#334155}
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<form class="form-card" action="<?php echo e(route('admin.about.update')); ?>" method="POST">
    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?><h1>Kelola About / Profil Pembuat</h1><p>Informasi ini tampil untuk semua pengunjung. Hanya admin yang dapat mengubahnya.</p>
    <div class="field"><label for="nama_pembuat">Nama Pembuat</label><input id="nama_pembuat" name="nama_pembuat" value="<?php echo e(old('nama_pembuat',$about->nama_pembuat)); ?>" maxlength="150" required></div>
    <div class="field"><label for="kelas">Kelas / Identitas</label><input id="kelas" name="kelas" value="<?php echo e(old('kelas',$about->kelas)); ?>" maxlength="100"></div>
    <div class="field"><label for="nama_aplikasi">Nama Aplikasi</label><input id="nama_aplikasi" name="nama_aplikasi" value="<?php echo e(old('nama_aplikasi',$about->nama_aplikasi)); ?>" maxlength="180" required></div>
    <div class="field"><label for="deskripsi">Deskripsi</label><textarea id="deskripsi" name="deskripsi" maxlength="2000" required><?php echo e(old('deskripsi',$about->deskripsi)); ?></textarea></div>
    <button class="btn" type="submit">Simpan Perubahan</button> <a class="btn btn-secondary" href="<?php echo e(route('about')); ?>">Lihat About</a>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Dini-laravel\resources\views/admin/about.blade.php ENDPATH**/ ?>