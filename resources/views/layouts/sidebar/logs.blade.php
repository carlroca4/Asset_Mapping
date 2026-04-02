<li class="sidebar-item {{ request()->routeIs('logs.*') ? 'active' : '' }}">
    <a href="{{ route('logs.index') ?? '#' }}" class="sidebar-link">
        <span class="sidebar-icon">📝</span>
        <span class="sidebar-text">Logs & Audit Trail</span>
    </a>
</li>