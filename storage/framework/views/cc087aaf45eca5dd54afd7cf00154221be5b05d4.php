<?php $__env->startSection('content'); ?>
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12">
    <div class="w-full max-w-md bg-white p-8 rounded shadow">
        <h2 class="text-xl font-semibold mb-4">Create an account</h2>
        <form method="POST" action="<?php echo e(route('register')); ?>" class="space-y-4">
            <?php echo csrf_field(); ?>

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input id="name" name="name" value="<?php echo e(old('name')); ?>" required autofocus class="mt-1 block w-full border border-gray-300 rounded px-3 py-2" />
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-600 text-sm mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" required class="mt-1 block w-full border border-gray-300 rounded px-3 py-2" />
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-600 text-sm mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input id="password" name="password" type="password" required class="mt-1 block w-full border border-gray-300 rounded px-3 py-2" />
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-600 text-sm mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div>
                <label for="password-confirm" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                <input id="password-confirm" name="password_confirmation" type="password" required class="mt-1 block w-full border border-gray-300 rounded px-3 py-2" />
            </div>

            <div>
                <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Register</button>
            </div>
            <div class="mt-4 text-sm text-gray-600">
                <p class="mb-2">Choose role:</p>
                <div class="flex items-center gap-4">
                    <label class="inline-flex items-center">
                        <input type="radio" name="is_admin" value="1" class="form-radio" <?php echo e(old('is_admin', '0') === '1' ? 'checked' : ''); ?>>
                        <span class="ml-2">Admin</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="is_admin" value="0" class="form-radio" <?php echo e(old('is_admin', '0') === '0' ? 'checked' : ''); ?>>
                        <span class="ml-2">User</span>
                    </label>
                </div>
                <p class="text-xs text-gray-500 mt-2">Select <strong>Admin</strong> only for trusted accounts.</p>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ANTHONY\resources\views/auth/register.blade.php ENDPATH**/ ?>