

<?php $__env->startSection('content'); ?>
<div class="container" style="padding-top: 10px;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card todo-card p-4">
                <h3 class="mb-4 text-center">Create New <span style="color: #01FFD4;">Task</span></h3>
                <form action="<?php echo e(route('tasks.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control bg-dark text-white border-secondary" placeholder="Example: Learn PHP" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control bg-dark text-white border-secondary" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deadline</label>
                        <input type="datetime-local" name="deadline" class="form-control bg-dark text-white border-secondary">
                    </div>
                    <button type="submit" class="btn btn-neon-cyan w-100 py-2 mt-3">Save Task</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ALIN\RPL\web-laravel\todo-app\resources\views/create.blade.php ENDPATH**/ ?>