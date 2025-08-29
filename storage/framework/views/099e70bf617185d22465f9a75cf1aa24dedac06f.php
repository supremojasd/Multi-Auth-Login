

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto p-4">
    <h1 class="text-2xl font-semibold mb-4">Create User</h1>

    <form action="<?php echo e(route('admin.users.store')); ?>" method="POST" class="bg-white p-6 rounded shadow">
        <?php echo csrf_field(); ?>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" name="name" value="<?php echo e(old('name')); ?>" class="mt-1 block w-full border-gray-300 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" value="<?php echo e(old('email')); ?>" class="mt-1 block w-full border-gray-300 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Password</label>
            <input type="password" name="password" class="mt-1 block w-full border-gray-300 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
            <input type="password" name="password_confirmation" class="mt-1 block w-full border-gray-300 rounded" required>
        </div>

        <div class="mb-4">
            <div class="text-sm text-gray-700 mb-2">Role</div>
            <div class="flex items-center gap-4">
                <label class="inline-flex items-center">
                    <input type="radio" name="is_admin" value="0" class="form-radio" checked>
                    <span class="ml-2 text-sm text-gray-700">User</span>
                </label>
                <label class="inline-flex items-center">
                    <input type="radio" name="is_admin" value="1" class="form-radio">
                    <span class="ml-2 text-sm text-gray-700">Admin</span>
                </label>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Create</button>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-gray-600">Cancel</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ANTHONY\resources\views/admin/users/create.blade.php ENDPATH**/ ?>