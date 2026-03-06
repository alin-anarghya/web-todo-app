

<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card todo-card p-4 shadow-lg border-0">
                <h3 class="fw-bold mb-4 text-center">Edit <span style="color: #7A00FF;">Tugas</span></h3>
                
                <form action="<?php echo e(route('tasks.update', $todo->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?> <div class="mb-3">
                        <label class="form-label">Judul Tugas</label>
                        <input type="text" name="title" class="form-control bg-dark text-white border-secondary" value="<?php echo e($todo->title); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control bg-dark text-white border-secondary" rows="3"><?php echo e($todo->description); ?></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Batas Waktu</label>
                        <input type="datetime-local" name="deadline" class="form-control bg-dark text-white border-secondary" 
                        value="<?php echo e($todo->deadline ? \Carbon\Carbon::parse($todo->deadline)->format('Y-m-d\TH:i') : ''); ?>">
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-neon-cyan py-2 fw-bold">UPDATE TUGAS</button>
                        <a href="<?php echo e(route('tasks')); ?>" class="btn btn-outline-secondary py-2">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ALIN\RPL\web-laravel\todo-app\resources\views/edit.blade.php ENDPATH**/ ?>