<div class="bg-white border-b border-gray-200 px-8 py-4 sticky top-0 z-10">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-bold text-gray-800">{{ $title ?? 'Dashboard' }}</h1>
        <div class="flex items-center gap-6">
            <!-- Search Bar -->
            <input type="text" placeholder="Search assets..." class="px-4 py-2 border border-gray-300 rounded-lg w-64 text-sm">
            
            <!-- User Profile & Logout -->
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-900 text-white rounded-full flex items-center justify-center font-bold">👤</div>
                    <div>
                        <p class="font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">Asset Officer</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium transition-colors">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
