<li class="sidebar-item {{ request()->routeIs('assets.*') ? 'active' : '' }}">
    <a href="{{ route('assets.index') ?? '#' }}" class="sidebar-link">
        <span class="sidebar-icon">📦</span>
        <span class="sidebar-text">Assets</span>
    </a>
</li>