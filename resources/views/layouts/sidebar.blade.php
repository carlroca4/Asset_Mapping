<div class="w-64 bg-blue-900 text-white overflow-y-auto">
	<div class="p-6">
		<div class="flex items-center gap-3 mb-8">
			<div class="w-12 h-12 bg-yellow-400 rounded-lg flex items-center justify-center font-bold text-blue-900">📦</div>
			<div>
				<p class="font-bold text-lg">Asset</p>
				<p class="font-bold text-lg">Lifecycle</p>
				<p class="text-xs text-blue-200">Management System</p>
			</div>
		</div>

		<!-- Navigation Menu -->
		<nav class="space-y-2">
			<a href="{{ route('admin_dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin_dashboard') ? 'bg-yellow-400 text-blue-900 font-medium' : 'text-blue-100 hover:bg-blue-800' }}">
				<span>📊</span> Dashboard
			</a>
			<a href="{{ route('admin.pages.assets') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.pages.assets') ? 'bg-yellow-400 text-blue-900 font-medium' : 'text-blue-100 hover:bg-blue-800' }}">
				<span>📦</span> Assets
			</a>
			<a href="{{ route('admin.pages.requests') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.pages.requests') ? 'bg-yellow-400 text-blue-900 font-medium' : 'text-blue-100 hover:bg-blue-800' }}">
				<span>📋</span> Requests
			</a>
			<a href="{{ route('admin.pages.disposal') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.pages.disposal') ? 'bg-yellow-400 text-blue-900 font-medium' : 'text-blue-100 hover:bg-blue-800' }}">
				<span>🗑️</span> Disposal & Pullout
			</a>
			<a href="{{ route('admin.pages.accountability') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.pages.accountability') ? 'bg-yellow-400 text-blue-900 font-medium' : 'text-blue-100 hover:bg-blue-800' }}">
				<span>👤</span> Accountability
			</a>
			<a href="{{ route('admin.pages.logs') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.pages.logs') ? 'bg-yellow-400 text-blue-900 font-medium' : 'text-blue-100 hover:bg-blue-800' }}">
				<span>📝</span> Logs & Audit Trail
			</a>
			<a href="{{ route('admin.pages.qr') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.pages.qr') ? 'bg-yellow-400 text-blue-900 font-medium' : 'text-blue-100 hover:bg-blue-800' }}">
				<span>📱</span> QR Management
			</a>
			<a href="{{ route('admin.pages.settings') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.pages.settings') ? 'bg-yellow-400 text-blue-900 font-medium' : 'text-blue-100 hover:bg-blue-800' }}">
				<span>⚙️</span> Settings
			</a>
		</nav>
	</div>
	<div class="p-6 text-blue-200 text-xs border-t border-blue-800 mt-auto">
		© 2026 University Asset Management
	</div>
</div>
