

<?php $__env->startSection('content'); ?>
<div class="min-h-[70vh]">
	<div class="max-w-6xl mx-auto px-4 py-8">
		<div class="flex items-center justify-between mb-6">
			<div>
				<h1 class="text-2xl font-semibold text-gray-800">Admin Dashboard</h1>
				<p class="text-sm text-gray-500">Welcome, <?php echo e(auth()->user()->name); ?> — <span class="font-mono text-xs"><?php echo e(auth()->user()->email); ?></span></p>
			</div>
			
		</div>
		<div class="grid gap-6 grid-cols-1 md:grid-cols-4">
			<!-- Left sidebar -->
			<aside class="bg-white shadow rounded p-4 md:col-span-1">
				<h3 class="text-sm font-semibold text-gray-700 mb-3">Navigation</h3>
				<nav class="space-y-2">
					<!-- User Management Dropdown -->
					<div x-data="{ open: false }" class="mb-4">
						<ul x-show="open" class="mt-2 ml-2 space-y-1" x-cloak>
							<li><a href="<?php echo e(route('admin.users.index')); ?>" class="block px-3 py-2 bg-black text-white rounded hover:bg-gray-800">Manage users</a></li>
							<li><a href="<?php echo e(route('admin.users.create')); ?>" class="block px-3 py-2 bg-green-600 text-white rounded hover:bg-green-700">Create User</a></li>
							<li><a href="<?php echo e(route('admin.register')); ?>" class="block px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Create Admin</a></li>
						</ul>
					</div>
    
			</aside>
			<div class="md:col-span-3">
				<div class="mt-0 mb-6">
					<div class="bg-white shadow rounded p-6">
						<h2 class="text-lg font-medium text-gray-700 mb-3">Overview</h2>
						<p class="text-sm text-gray-600 mb-4">Quick snapshot of your application's users and activity.</p>
						<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
							<div class="flex items-center space-x-4 p-4 bg-gray-50 rounded shadow-sm h-28">
								<div class="flex-shrink-0">
									<div class="w-12 h-12 rounded-full bg-indigo-50 flex items-center justify-center">
										<!-- users icon -->
										<svg class="w-6 h-6 text-indigo-600" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M13 7a3 3 0 11-6 0 3 3 0 016 0zM4 14s1-1 4-1 4 1 4 1v1H4v-1zM14 14s1-1 4-1 4 1 4 1v1h-8v-1z"/></svg>
									</div>
								</div>
								<div class="flex-1">
									<div class="text-xs text-gray-500">Active users</div>
									<div id="active-users-count" class="text-2xl font-bold text-gray-800"><?php echo e(\App\Models\User::whereNull('deleted_at')->count()); ?></div>
								</div>
							</div>

							<div class="flex items-center space-x-4 p-4 bg-gray-50 rounded shadow-sm h-28">
								<div class="flex-shrink-0">
									<div class="w-12 h-12 rounded-full bg-yellow-50 flex items-center justify-center">
										<!-- archive icon -->
										<svg class="w-6 h-6 text-yellow-600" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M3 3h14v4H3V3zm2 6h10v6a2 2 0 01-2 2H7a2 2 0 01-2-2V9zm3 2v2h4v-2H8z"/></svg>
									</div>
								</div>
								<div class="flex-1">
									<div class="text-xs text-gray-500">Archived users</div>
									<div id="archived-users-count" class="text-2xl font-bold text-gray-800"><?php echo e(\App\Models\User::onlyTrashed()->count()); ?></div>
								</div>
							</div>

							<div class="flex items-center space-x-4 p-4 bg-gray-50 rounded shadow-sm h-28">
								<div class="flex-shrink-0">
									<div class="w-12 h-12 rounded-full bg-green-50 flex items-center justify-center">
										<!-- admin shield icon -->
										<svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M10 2L2 5v4c0 5 4 9 8 9s8-4 8-9V5l-8-3zM9 8h2v5H9V8z"/></svg>
									</div>
								</div>
								<div class="flex-1">
									<div class="text-xs text-gray-500">Admin profiles</div>
									<div id="admin-profiles-count" class="text-2xl font-bold text-gray-800"><?php echo e(\App\Models\User::where('is_admin', true)->count()); ?></div>
								</div>
							</div>

							<div class="flex items-center space-x-4 p-4 bg-gray-50 rounded shadow-sm h-28">
								<div class="flex-shrink-0">
									<div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center">
										<!-- new signups icon -->
										<svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M8 9a3 3 0 100-6 3 3 0 000 6zm4 2H4a2 2 0 00-2 2v1h12v-1a2 2 0 00-2-2zM14 7h2v6h-2V7z"/></svg>
									</div>
								</div>
								<div class="flex-1">
									<div class="text-xs text-gray-500">New signups (7d)</div>
									<div id="new-signups-count" class="text-2xl font-bold text-gray-800"><?php echo e(\App\Models\User::whereNull('deleted_at')->where('created_at', '>=', now()->subDays(7))->count()); ?></div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="mt-6 text-sm text-gray-600">
			<a href="<?php echo e(route('admin.dashboard')); ?>" class="mr-4 text-indigo-600">Dashboard</a>
			<a href="<?php echo e(url('/')); ?>" class="mr-4">Home</a>
		</div>

		<!-- Recent Activity (clean, timeline-style) -->
		<div class="max-w-6xl mx-auto px-4 py-6">
			<div class="bg-white rounded shadow p-4">
				<div class="mb-3">
					<h3 class="text-lg font-medium text-gray-800">Recent Activity</h3>
				</div>
				<?php
					$activities = \App\Models\Activity::with(['actor','target'])->latest()->limit(10)->get();
				?>
				<div class="flow-root">
					<ul class="divide-y divide-gray-100">
						<?php $__empty_1 = true; $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $act): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
							<li class="py-3 flex space-x-3">
								<div class="flex-shrink-0">
									<div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-sm font-semibold text-gray-700"><?php echo e(strtoupper(substr($act->actor?->name ?? 'S',0,1))); ?></div>
								</div>
								<div class="min-w-0 flex-1">
									<p class="text-sm text-gray-800">
										<span class="font-medium"><?php echo e($act->actor?->name ?? 'System'); ?></span>
										<span class="text-gray-600"> <?php echo e($act->message); ?></span>
									</p>
									<div class="mt-1 flex items-center text-xs text-gray-500 space-x-3">
										<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium <?php if($act->action == 'create'): ?> bg-green-100 text-green-800 <?php elseif($act->action == 'delete'): ?> bg-red-100 text-red-800 <?php elseif($act->action == 'update'): ?> bg-yellow-100 text-yellow-800 <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
											<?php echo e(ucfirst($act->action ?? 'info')); ?>

										</span>
										<?php if($act->target): ?>
											<span>• Target: <a href="<?php echo e(route('admin.users.edit', $act->target)); ?>" class="text-indigo-600 hover:underline"><?php echo e($act->target->name); ?></a></span>
										<?php endif; ?>
										<span>• <?php echo e($act->created_at->diffForHumans()); ?></span>
									</div>
								</div>
							</li>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
							<li class="py-2 text-gray-500">No recent activity.</li>
						<?php endif; ?>
					</ul>
				</div>
			</div>
		</div>
	</div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function(){
	// Sidebar toggle fallback for when Alpine isn't active
	document.querySelectorAll('.sidebar-toggle').forEach(btn => {
		btn.addEventListener('click', function(){
			const target = this.dataset.target;
			const el = document.getElementById(target);
			if (!el) return;
			el.classList.toggle('hidden');
		});
	});

	// Fetch live stats (AJAX) and update DOM
	const statsUrl = "<?php echo e(route('admin.users.stats')); ?>";
	async function fetchStats(){
		try{
			const res = await fetch(statsUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
			if (!res.ok) return;
			const data = await res.json();
			const setText = (id, value) => {
				const el = document.getElementById(id);
				if (el && (value !== undefined && value !== null)) el.textContent = value;
			};
			setText('active-users-count', data.active_users);
			setText('new-signups-count', data.new_signups);
			if (data.deleted_count !== undefined) {
				const el = document.getElementById('count-deleted');
				if (el) el.textContent = `(${data.deleted_count})`;
			}
			if (data.admin_count !== undefined) {
				const el = document.getElementById('count-admins');
				if (el) el.textContent = `(${data.admin_count})`;
			}
		} catch (err) {
			// don't break the page on stats errors
			console.debug('fetchStats error', err);
		}
	}

	// Initial fetch and periodic refresh
	fetchStats();
	setInterval(fetchStats, 60 * 1000); // refresh every 60s
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ANTHONY\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>