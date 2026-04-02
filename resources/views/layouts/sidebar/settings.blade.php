<li class="sidebar-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
    <a href="{{ route('settings.index') ?? '#' }}" class="sidebar-link">
        <span class="sidebar-icon">⚙️</span>
        <span class="sidebar-text">Settings</span>
    </a>
</li>