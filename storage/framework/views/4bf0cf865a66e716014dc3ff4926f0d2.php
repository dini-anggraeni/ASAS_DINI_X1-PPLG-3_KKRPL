<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'PPLG | Informasi Jurusan'); ?></title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0;font-family:Arial,Helvetica,sans-serif}
        body{background:#202124;color:#17212b;line-height:1.5}
        .page-wrapper{max-width:1100px;min-height:100vh;margin:auto;background:#fff;display:flex}
        .left-rail{width:76px;flex-shrink:0;background:#a8d7e5}
        .main-column{min-width:0;flex:1}
        .top-bar{min-height:54px;background:#4dd0f1;padding:12px 28px;display:flex;justify-content:flex-end;align-items:center;gap:22px;flex-wrap:wrap}
        .top-bar a,.top-bar button{color:#123047;text-decoration:none;background:none;border:0;cursor:pointer;font-size:14px;font-weight:600}
        .top-bar a:hover,.top-bar button:hover{text-decoration:underline}
        .content-area{padding:26px 34px 40px}
        .alert-success,.alert-error{padding:11px 14px;border-radius:7px;margin-bottom:16px;font-size:14px}
        .alert-success{background:#dcfce7;color:#166534}.alert-error{background:#fee2e2;color:#991b1b}
        input,textarea,button{font:inherit} input,textarea{max-width:100%}
        @media(max-width:700px){.left-rail{width:12px}.content-area{padding:18px 16px 28px}.top-bar{justify-content:center;padding:12px;gap:14px}.top-bar a,.top-bar button{font-size:13px}}
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body><div class="page-wrapper"><aside class="left-rail" aria-hidden="true"></aside><div class="main-column">
<header class="top-bar">
    <a href="<?php echo e(route('home')); ?>">Dashboard</a><a href="<?php echo e(route('home')); ?>#data-guru">Data Guru</a><a href="<?php echo e(route('about')); ?>">About</a>
    <?php if(auth()->guard()->check()): ?>
        <?php if(auth()->user()->is_admin): ?>
            <a href="<?php echo e(route('guru.index')); ?>">Kelola Data</a><a href="<?php echo e(route('admin.about')); ?>">Edit About</a>
            <form action="<?php echo e(route('logout')); ?>" method="POST"><?php echo csrf_field(); ?><button type="submit">Logout</button></form>
        <?php endif; ?>
    <?php else: ?> <a href="<?php echo e(route('login')); ?>">Login Admin</a> <?php endif; ?>
</header>
<main class="content-area">
    <?php if(session('success')): ?><div class="alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>
    <?php if($errors->any()): ?><div class="alert-error"><ul style="margin-left:18px"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
    <?php echo $__env->yieldContent('content'); ?>
</main></div></div></body></html>
<?php /**PATH C:\laragon\www\Dini-laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>