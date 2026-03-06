

<?php $__env->startSection('content'); ?>
<div class="container home-container">
    <div class="row min-vh-75 align-items-center">
        <div class="col-md-6">
            <h1 class="display-4 fw-bold">Manage Your Tasks <span style="color: #01FFD4;">Easily.</span></h1>
            <p class="lead opacity-75">A minimal and powerful ToDo application designed to help you stay focused on your most important tasks.</p>
            <a href="<?php echo e(route('tasks')); ?>" class="btn btn-neon-cyan btn-lg px-4 mt-3">See Tasks</a>
        </div>
        <div class="col-md-6 text-center">
            <div style="font-size: 10rem; color: #7A00FF; filter: drop-shadow(0 0 20px #7A00FF);">
                <i class="bi bi-check2-square"></i>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ALIN\RPL\web-laravel\todo-app\resources\views/home.blade.php ENDPATH**/ ?>