<div class="w-64 bg-blue-900 text-white overflow-y-auto">
    <div class="p-6">
        <div class="flex items-center gap-3 mb-8">
            <div class="w-12 h-12 bg-yellow-400 rounded-lg flex items-center justify-center font-bold text-blue-900">📦</div>
            <div>
                <p class="font-bold text-lg">AssetFlow</p>
                <p class="text-xs text-blue-200">Management System</p>
            </div>
        </div>

        <!-- User Navigation Menu (Unit Head / User) -->
        <nav class="space-y-2">
            <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-yellow-400 text-blue-900 font-medium' : 'text-blue-100 hover:bg-blue-800' }}">
                <span class="text-xl">📊</span>
                <span>Dashboard</span>
            </a>

            <a href="{{ Route::has('user.assets') ? route('user.assets') : (Route::has('admin.pages.assets') ? route('admin.pages.assets') : (Route::has('unit_head_dashboard') ? route('unit_head_dashboard') : url('/'))) }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('user.assets') ? 'bg-yellow-400 text-blue-900 font-medium' : 'text-blue-100 hover:bg-blue-800' }}">
                <span class="text-xl">📦</span>
                <span>My Assets</span>
            </a>

            <a href="{{ Route::has('qr.scanner') ? route('qr.scanner') : (Route::has('admin.pages.qr') ? route('admin.pages.qr') : (Route::has('unit_head_dashboard') ? route('unit_head_dashboard') : url('/'))) }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('qr.scanner') ? 'bg-yellow-400 text-blue-900 font-medium' : 'text-blue-100 hover:bg-blue-800' }}">
                <span class="text-xl">📱</span>
                <span>QR Scanner</span>
            </a>

            <a href="{{ Route::has('user.requests') ? route('user.requests') : (Route::has('admin.pages.requests') ? route('admin.pages.requests') : (Route::has('unit_head_dashboard') ? route('unit_head_dashboard') : url('/'))) }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('user.requests') ? 'bg-yellow-400 text-blue-900 font-medium' : 'text-blue-100 hover:bg-blue-800' }}">
                <span class="text-xl">📋</span>
                <span>Requests</span>
            </a>
        </nav>
    </div>
    <div class="p-6 text-blue-200 text-xs border-t border-blue-800 mt-auto">
        © 2026 University Asset Management
    </div>
</div>
