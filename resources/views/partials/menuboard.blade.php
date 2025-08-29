<div class="menuboard">
    <div class="menuboard-inner container">
        <div class="menu-item">
            <a href="{{ route('home') }}">Home</a>
        </div>
        @auth
        @if(auth()->user()->is_admin ?? false)
        <div class="menu-item">
            <a href="{{ route('admin.dashboard') }}">Admin</a>
        </div>
        @else
        <div class="menu-item">
            <a href="{{ route('user.dashboard') }}">Dashboard</a>
        </div>
        @endif
        @endauth
    </div>
</div>
