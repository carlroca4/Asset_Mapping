<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} - Register</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: "Instrument Sans", ui-sans-serif, system-ui, sans-serif; }
        </style>
    @endif
</head>
<body class="bg-gradient-to-br from-blue-700 to-blue-900 min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md">
        <!-- Logo Placeholder & Header -->
        <div class="text-center mb-8">
            <div class="mb-4">
                <p class="text-white text-sm font-semibold">Logo of System</p>
            </div>
            <h1 class="text-5xl font-black text-yellow-400 mb-8">
                WEBSITE NAME
            </h1>
        </div>

        <!-- Form Container -->
        <div class="bg-blue-600 rounded-lg p-8 border border-blue-500">
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <!-- Username -->
                <div>
                    <label for="name" class="block text-white text-sm font-medium mb-2">Username</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                        class="w-full px-4 py-2 rounded-md border-0 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    />
                    @error('name')
                        <span class="text-red-300 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-white text-sm font-medium mb-2">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                        class="w-full px-4 py-2 rounded-md border-0 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    />
                    @error('email')
                        <span class="text-red-300 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Department -->
                <div>
                    <label for="department" class="block text-white text-sm font-medium mb-2">Department</label>
                    <input
                        id="department"
                        type="text"
                        name="department"
                        value="{{ old('department') }}"
                        class="w-full px-4 py-2 rounded-md border-0 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    />
                    @error('department')
                        <span class="text-red-300 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-white text-sm font-medium mb-2">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        class="w-full px-4 py-2 rounded-md border-0 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    />
                    @error('password')
                        <span class="text-red-300 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-white text-sm font-medium mb-2">Confirm Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        class="w-full px-4 py-2 rounded-md border-0 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    />
                    @error('password_confirmation')
                        <span class="text-red-300 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Sign Up & Back Buttons -->
                <div class="flex gap-3 mt-6">
                    <button
                        type="submit"
                        class="flex-1 bg-yellow-400 hover:bg-yellow-300 text-blue-700 font-bold py-2 rounded-md transition-colors duration-200"
                    >
                        Sign Up
                    </button>
                    <a
                        href="/"
                        class="flex-1 bg-blue-500 hover:bg-blue-400 text-white font-bold py-2 rounded-md transition-colors duration-200 text-center"
                    >
                        Back
                    </a>
                </div>

                <!-- Login Link -->
                <div class="text-center mt-4">
                    <a
                        href="{{ route('login') }}"
                        class="text-blue-100 hover:text-white text-sm underline transition-colors"
                    >
                        Already registered?
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
