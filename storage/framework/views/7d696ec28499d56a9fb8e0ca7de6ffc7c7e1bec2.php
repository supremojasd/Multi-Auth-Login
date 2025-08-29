

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto p-4">
    <h1 class="text-2xl font-semibold mb-4">Edit User</h1>

    <form action="<?php echo e(route('admin.users.update', $user)); ?>" method="POST" class="bg-white p-6 rounded shadow">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>" class="mt-1 block w-full border-gray-300 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" class="mt-1 block w-full border-gray-300 rounded" required>
        </div>

        <!-- removed is_admin field from edit form; only admins can change roles elsewhere -->

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">New Password (optional)</label>
            <input type="password" name="password" class="mt-1 block w-full border-gray-300 rounded" autocomplete="new-password">
            <p class="text-xs text-gray-500 mt-1">Leave blank to keep the current password.</p>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Confirm New Password</label>
            <input type="password" name="password_confirmation" class="mt-1 block w-full border-gray-300 rounded" autocomplete="new-password">
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Save</button>
            <a href="<?php echo e(route('admin.users.index')); ?>" class="text-gray-600">Cancel</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ANTHONY\resources\views/admin/users/edit.blade.php ENDPATH**/ ?>