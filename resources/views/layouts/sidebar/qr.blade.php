<li class="sidebar-item {{ request()->routeIs('qr.*') ? 'active' : '' }}">
    <a href="{{ route('qr.index') ?? '#' }}" class="sidebar-link">
        <span class="sidebar-icon">🔲</span>
        <span class="sidebar-text">QR Management</span>
    </a>
</li>