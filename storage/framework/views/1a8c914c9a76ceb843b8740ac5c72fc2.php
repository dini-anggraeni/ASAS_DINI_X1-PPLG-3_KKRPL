<?php $__env->startSection('title', 'Login Admin - PPLG'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .login-box {
        max-width: 400px;
        margin: 30px auto;
        background-color: #f9fafb;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 24px;
    }
    .login-box h1 {
        font-size: 22px;
        margin-bottom: 6px;
    }
    .login-box p {
        font-size: 13px;
        color: #4b5563;
        margin-bottom: 18px;
    }
    .form-group {
        margin-bottom: 14px;
    }
    .form-group label {
        display: block;
        font-size: 13px;
        margin-bottom: 5px;
        font-weight: bold;
    }
    .form-group input[type="email"],
    .form-group input[type="password"] {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid #9ca3af;
        border-radius: 5px;
        font-size: 14px;
    }
    .btn-primary {
        width: 100%;
        padding: 10px;
        background-color: #4dd0f1;
        border: none;
        border-radius: 5px;
        font-weight: bold;
        font-size: 14px;
        cursor: pointer;
    }
    .btn-primary:hover {
        background-color: #22c1ea;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="login-box">
        <h1>Login Admin</h1>
        <p>Masuk untuk menambah, mengedit, atau menghapus data guru PPLG.</p>

        <form action="<?php echo e(route('login.post')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label style="font-weight:normal; display:flex; align-items:center; gap:6px;">
                    <input type="checkbox" name="remember"> Ingat saya
                </label>
            </div>

            <button type="submit" class="btn-primary">Masuk</button>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Dini-laravel\resources\views/auth/login.blade.php ENDPATH**/ ?>