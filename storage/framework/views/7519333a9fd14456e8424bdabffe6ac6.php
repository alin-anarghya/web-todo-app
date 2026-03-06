

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-white mb-0">Task <span class="text-gradient">Manager</span></h2>
            <p class="text-muted small">You have 3 active tasks today.</p>
        </div>
        <a href="/todo/create" class="btn btn-neon shadow-sm">
            <i class="bi bi-plus-lg"></i> New Task
        </a>
    </div>

    <div class="row g-3">
        <div class="col-12">
            <div class="todo-card p-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="status-indicator-pending me-3"></div>
                    <div>
                        <h5 class="mb-1 text-white">Solder PCB Robotika</h5>
                        <p class="mb-0 text-muted small">Jangan lupa pakai masker dan cek jalur VCC.</p>
                    </div>
                </div>
                <div class="text-end">
                    <span class="badge bg-dark-input text-neon border-neon-subtle">Pending</span>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="todo-card p-3 d-flex align-items-center justify-content-between completed">
                <div class="d-flex align-items-center">
                    <div class="status-indicator-done me-3"></div>
                    <div>
                        <h5 class="mb-1 text-white">Beli Komponen ESP32</h5>
                        <p class="mb-0 text-muted small text-decoration-line-through">Selesai pada: 04 Maret 2026</p>
                    </div>
                </div>
                <div class="text-end">
                    <i class="bi bi-check-circle-fill text-neon fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ALIN\RPL\web-laravel\todo-app\resources\views/index.blade.php ENDPATH**/ ?>