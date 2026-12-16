


<?php $__env->startSection('title', 'Edit Data Guru'); ?>

<?php $__env->startSection('content'); ?>
    <h1 style="font-size:24px; margin-bottom:16px;">Edit Data Guru</h1>

    <form action="<?php echo e(route('guru.update', $guru)); ?>" method="POST" style="max-width:460px;">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div style="margin-bottom:14px;">
            <label style="display:block; font-size:13px; font-weight:bold; margin-bottom:5px;">Nama Guru</label>
            <input type="text" name="nama_guru" value="<?php echo e(old('nama_guru', $guru->nama_guru)); ?>" required style="width:100%; padding:9px; border:1px solid #9ca3af; border-radius:5px;">
        </div>

        <div style="margin-bottom:16px;">
            <label style="display:block; font-size:13px; font-weight:bold; margin-bottom:5px;">Mata Pelajaran</label>
            <input type="text" name="mata_pelajaran" value="<?php echo e(old('mata_pelajaran', $guru->mata_pelajaran)); ?>" required style="width:100%; padding:9px; border:1px solid #9ca3af; border-radius:5px;">
        </div>

        <button type="submit" style="padding:9px 18px; background:#4dd0f1; border:none; border-radius:5px; font-weight:bold; cursor:pointer;">Perbarui</button>
        <a href="<?php echo e(route('guru.index')); ?>" style="margin-left:10px; font-size:13px; color:#374151;">Batal</a>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Dini-laravel\resources\views/guru/edit.blade.php ENDPATH**/ ?>