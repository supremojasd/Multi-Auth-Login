

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto p-4">
	<div class="flex items-center justify-between mb-4">
		<h1 class="text-2xl font-semibold">User Management</h1>
		<a href="<?php echo e(route('admin.users.create')); ?>" class="bg-green-600 text-white px-3 py-2 rounded">Create User</a>
	</div>

	<div class="overflow-x-auto bg-white rounded shadow">
		<!-- Search / Filters -->
		<form method="GET" action="<?php echo e(route('admin.users.index')); ?>" class="p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
			<div class="flex items-center gap-2 w-full md:w-2/3">
				<input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Search name or email..." class="w-full md:w-1/2 border rounded px-3 py-2" />
				<select name="role" class="border rounded px-3 py-2">
					<option value="">All roles / status</option>
					<option value="active" <?php echo e(request('role') == 'active' ? 'selected' : ''); ?>>Active</option>
					<option value="archived" <?php echo e(request('role') == 'archived' ? 'selected' : ''); ?>>Archived</option>
					<option value="admin" <?php echo e(request('role') == 'admin' ? 'selected' : ''); ?>>Admin</option>
					<option value="user" <?php echo e(request('role') == 'user' ? 'selected' : ''); ?>>User</option>
				</select>
			</div>
			<div class="flex items-center gap-2">
				<button type="submit" class="bg-blue-600 text-white px-3 py-2 rounded">Search</button>
				<a href="<?php echo e(route('admin.users.index')); ?>" class="border px-3 py-2 rounded">Reset</a>
			</div>
		</form>

		<table class="min-w-full divide-y divide-gray-200 table-auto">
			<thead class="bg-gray-50">
				<tr>
					<th class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider bg-black">
								<div class="flex items-center gap-2">
						<!-- ID icon -->
						<svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V8H3v11a2 2 0 002 2z"></path></svg>
									<span>ID</span>
								</div>
							</th>
			<th class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider bg-black">
						<div class="flex items-center gap-2">
				<!-- User icon -->
				<svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.62 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
							<span>Name</span>
						</div>
					</th>
			<th class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider bg-black">
						<div class="flex items-center gap-2">
				<!-- Mail icon -->
				<svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-18 8h18V6a2 2 0 00-2-2H5a2 2 0 00-2 2v10z"></path></svg>
							<span>Email</span>
						</div>
					</th>
			<th class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider bg-black">
						<div class="flex items-center gap-2">
				<!-- Role icon -->
				<svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c2.21 0 4-1.343 4-3s-1.79-3-4-3-4 1.343-4 3 1.79 3 4 3zM6 19a6 6 0 0112 0"></path></svg>
							<span>Role</span>
						</div>
					</th>
			<th class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider bg-black">
						<div class="flex items-center gap-2">
				<!-- Status icon -->
				<svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
							<span>Status</span>
						</div>
					</th>
			<th class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider bg-black">
						<div class="flex items-center gap-2">
				<!-- Actions icon -->
				<svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16"></path></svg>
							<span>Actions</span>
						</div>
					</th>
				</tr>
			</thead>
			<tbody class="bg-white divide-y divide-gray-200">
				<?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				<tr class="hover:bg-gray-50">
					<td class="px-4 py-3 text-sm text-gray-700"><?php echo e($user->id); ?></td>
					<td class="px-4 py-3 text-sm text-gray-700"><?php echo e($user->name); ?></td>
					<td class="px-4 py-3 text-sm text-gray-700"><?php echo e($user->email); ?></td>
					<td class="px-4 py-3 text-sm">
						<?php if($user->is_admin): ?>
							<span class="inline-flex items-center text-green-700 bg-green-100 px-2 py-1 rounded text-xs">
								<!-- admin badge icon -->
								<svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a2 2 0 012 2v1h2a2 2 0 012 2v2h-2v6H6v-6H4V7a2 2 0 012-2h2V4a2 2 0 012-2z"/></svg>
								Admin
							</span>
						<?php else: ?>
							<span class="inline-flex items-center text-blue-700 bg-blue-100 px-2 py-1 rounded text-xs">
								<!-- user badge icon -->
								<svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a4 4 0 100 8 4 4 0 000-8zm0 10a7 7 0 00-6 3.5V18h12v-2.5A7 7 0 0010 12z"/></svg>
								User
							</span>
						<?php endif; ?>
					</td>
					<td class="px-4 py-3 text-sm">
						<?php if($user->deleted_at): ?>
							<span class="inline-flex items-center text-yellow-700 bg-yellow-100 px-2 py-1 rounded text-xs">
								<!-- archived icon -->
								<svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M6 2h8l2 4H4l2-4zM4 8h12v8a2 2 0 01-2 2H6a2 2 0 01-2-2V8z"/></svg>
								Archived
							</span>
						<?php else: ?>
							<span class="inline-flex items-center text-green-700 bg-green-100 px-2 py-1 rounded text-xs">
								<!-- active icon -->
								<svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 6.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l7-7a1 1 0 000-1.414z"/></svg>
								Active
							</span>
						<?php endif; ?>
					</td>
					<td class="px-4 py-3 text-sm">
						<div class="flex items-center gap-3">
							<?php if($user->deleted_at): ?>
								<form action="<?php echo e(route('admin.users.restore', $user)); ?>" method="POST">
									<?php echo csrf_field(); ?>
									<button type="submit" class="bg-yellow-50 text-yellow-700 px-2 py-1 rounded hover:bg-yellow-100 text-sm">Restore</button>
								</form>
							<?php else: ?>
								<?php if(!$user->is_admin): ?>
									<a href="<?php echo e(route('admin.users.edit', $user)); ?>" class="bg-indigo-50 text-indigo-700 px-2 py-1 rounded hover:bg-indigo-100 text-sm" title="Edit">Edit</a>
									<button type="button" data-user-id="<?php echo e($user->id); ?>" class="delete-btn bg-red-50 text-red-700 px-2 py-1 rounded hover:bg-red-100 border-0 text-sm">Delete</button>
								<?php else: ?>
									<span class="text-xs text-gray-500">(protected)</span>
								<?php endif; ?>
							<?php endif; ?>
						</div>
					</td>
				</tr>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			</tbody>
		</table>
	</div>

	
	<div class="mt-4">
		<?php echo e($users->links()); ?>

	</div>

	<div class="mt-4 flex justify-end">
		<a href="<?php echo e(route('admin.dashboard')); ?>" class="bg-black text-white px-4 py-2 rounded hover:bg-gray-800">Back to Dashboard</a>
	</div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function(){
	const deleteBtns = document.querySelectorAll('.delete-btn');
	if(!deleteBtns.length) return;

	
	const modal = document.createElement('div');
	modal.className = 'fixed inset-0 z-50 hidden flex items-center justify-center bg-black bg-opacity-40';
	modal.innerHTML = `
		<div class="bg-white rounded shadow-lg p-6 max-w-sm w-full">
			<h3 class="text-lg font-semibold mb-2">Confirm archive</h3>
			<p class="mb-4">Are you sure you want to archive this user?</p>
			<div class="flex justify-end gap-2">
				<button id="cancel-delete" class="px-3 py-1 rounded border">Cancel</button>
				<form id="delete-form" method="POST" class="m-0">
					<?php echo csrf_field(); ?>
					<?php echo method_field('DELETE'); ?>
					<button id="confirm-delete" type="submit" class="bg-red-600 text-white px-3 py-1 rounded">Archive</button>
				</form>
			</div>
		</div>
	`;
	document.body.appendChild(modal);

	const deleteForm = document.getElementById('delete-form');
	const confirmDelete = document.getElementById('confirm-delete');
	const cancelDelete = document.getElementById('cancel-delete');

	deleteBtns.forEach(btn => {
		btn.addEventListener('click', function(){
			const id = this.getAttribute('data-user-id');
			deleteForm.action = `/admin/users/${id}`;
			modal.classList.remove('hidden');
		});
	});

	cancelDelete.addEventListener('click', function(){ modal.classList.add('hidden'); });
	// clicking outside modal closes it
	modal.addEventListener('click', function(e){ if(e.target === modal) modal.classList.add('hidden'); });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ANTHONY\resources\views/admin/users/index.blade.php ENDPATH**/ ?>