<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'Laravel')); ?></title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Tailwind CSS (CDN for quick use) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Vite scripts (JS) -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/app.js']); ?>
</head>
<body>
    <div id="app">
        <header class="bg-white shadow">
            <div class="container mx-auto px-4 py-3 flex items-center justify-between">
                <a href="<?php echo e(url('/')); ?>" class="text-lg font-semibold text-gray-800"><?php echo e(config('app.name', 'Laravel')); ?></a>

                <nav class="flex items-center space-x-4">
                    <?php if(auth()->guard()->guest()): ?>
                        <?php if(Route::has('login')): ?>
                            <a href="<?php echo e(route('login')); ?>" class="text-sm text-gray-700 hover:text-gray-900">Login</a>
                        <?php endif; ?>
                        <?php if(Route::has('register')): ?>
                            <a href="<?php echo e(route('register')); ?>" class="text-sm text-gray-700 hover:text-gray-900">Register</a>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="relative">
                            <button id="user-menu-button" type="button" class="flex items-center gap-2 text-sm text-gray-700" aria-haspopup="true" aria-expanded="false" aria-controls="user-menu-dropdown">
                                <span><?php echo e(Auth::user()->name); ?></span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div id="user-menu-dropdown" class="absolute right-0 mt-2 w-40 bg-white border rounded shadow py-1 hidden z-50" role="menu" aria-hidden="true">
                                <a href="#" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                                <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="hidden"><?php echo csrf_field(); ?></form>
                            </div>
                        </div>
                    <?php endif; ?>
                </nav>
            </div>
        </header>
    <?php echo $__env->make('partials.menuboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <main class="py-4">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</body>

    <!-- Bootstrap Bundle JS (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    // Native dropdown toggle for user menu. Works regardless of Alpine.
    document.addEventListener('DOMContentLoaded', function(){
        const btn = document.getElementById('user-menu-button');
        const dropdown = document.getElementById('user-menu-dropdown');
        if (!btn || !dropdown) return;

        function showMenu(){
            dropdown.classList.remove('hidden');
            dropdown.setAttribute('aria-hidden','false');
            btn.setAttribute('aria-expanded','true');
        }
        function hideMenu(){
            dropdown.classList.add('hidden');
            dropdown.setAttribute('aria-hidden','true');
            btn.setAttribute('aria-expanded','false');
        }

        let open = false;
        btn.addEventListener('click', function(e){
            e.stopPropagation();
            open = !open;
            open ? showMenu() : hideMenu();
        });

        // Close when clicking outside
        document.addEventListener('click', function(){ if (open) { open = false; hideMenu(); } });

        // Close on Escape
        document.addEventListener('keydown', function(e){ if (e.key === 'Escape' && open) { open = false; hideMenu(); } });

        // Prevent clicks inside dropdown from closing immediately
        dropdown.addEventListener('click', function(e){ e.stopPropagation(); });
    });
    </script>
    <script>
    // Status modal for session messages
    document.addEventListener('DOMContentLoaded', function(){
        const status = <?php echo json_encode(session('status'), 15, 512) ?>;
        if(status){
            // create modal element
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40';
            modal.innerHTML = `
                <div class="bg-white rounded shadow-lg p-6 max-w-sm w-full">
                    <h3 class="text-lg font-semibold mb-2">Notice</h3>
                    <p class="mb-4">${status}</p>
                    <div class="text-right">
                        <button id="status-modal-close" class="bg-indigo-600 text-white px-3 py-1 rounded">OK</button>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
            document.getElementById('status-modal-close').addEventListener('click', function(){ modal.remove(); });
            // auto close after 4s
            setTimeout(()=> modal.remove(), 4000);
        }
    });
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</html>
<?php /**PATH C:\xampp\htdocs\ANTHONY\resources\views/layouts/app.blade.php ENDPATH**/ ?>