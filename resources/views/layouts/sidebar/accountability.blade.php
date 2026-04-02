<li class="sidebar-item {{ request()->routeIs('accountability.*') ? 'active' : '' }}">
    <a href="{{ route('accountability.index') ?? '#' }}" class="sidebar-link">
        <span class="sidebar-icon">👥</span>
        <span class="sidebar-text">Accountability</span>
    </a>
</li>