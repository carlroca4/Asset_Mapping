<li class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
    <a href="{{ route('admin.dashboard') ?? '#' }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-yellow-400 text-blue-900 rounded-lg font-medium' : 'text-blue-100 hover:bg-blue-800 rounded-lg' }}">
        <span>📊</span>
        <span class="ml-2">Dashboard</span>
    </a>
</li>