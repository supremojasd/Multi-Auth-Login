<div class="menuboard">
    <div class="menuboard-inner container">
        <div class="menu-item">
            <a href="<?php echo e(route('home')); ?>">Home</a>
        </div>
        <?php if(auth()->guard()->check()): ?>
        <?php if(auth()->user()->is_admin ?? false): ?>
        <div class="menu-item">
            <a href="<?php echo e(route('admin.dashboard')); ?>">Admin</a>
        </div>
        <?php else: ?>
        <div class="menu-item">
            <a href="<?php echo e(route('user.dashboard')); ?>">Dashboard</a>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\ANTHONY\resources\views/partials/menuboard.blade.php ENDPATH**/ ?>