<li class="sidebar-item {{ request()->routeIs('disposal.*') ? 'active' : '' }}">
    <a href="{{ route('disposal.index') ?? '#' }}" class="sidebar-link">
        <span class="sidebar-icon">🗑️</span>
        <span class="sidebar-text">Disposal & Pullout</span>
    </a>
</li>