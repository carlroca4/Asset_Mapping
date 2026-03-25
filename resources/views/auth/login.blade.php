<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} - Login</title>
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
            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email or Username -->
                <div>
                    <label for="email" class="block text-white text-sm font-medium mb-2">Username or Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        class="w-full px-4 py-2 rounded-md border-0 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    />
                    @error('email')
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
                        autocomplete="current-password"
                        class="w-full px-4 py-2 rounded-md border-0 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    />
                    @error('password')
                        <span class="text-red-300 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Forgot Password Link -->
                <div class="text-right">
                    @if (Route::has('password.request'))
                        <a
                            href="{{ route('password.request') }}"
                            class="text-blue-100 hover:text-white text-sm underline transition-colors"
                        >
                            Forgot Password?
                        </a>
                    @endif
                </div>

                <!-- Login & Back Buttons -->
                <div class="flex gap-3 mt-6">
                    <button
                        type="submit"
                        class="flex-1 bg-yellow-400 hover:bg-yellow-300 text-blue-700 font-bold py-2 rounded-md transition-colors duration-200"
                    >
                        Login
                    </button>
                    <a
                        href="/"
                        class="flex-1 bg-blue-500 hover:bg-blue-400 text-white font-bold py-2 rounded-md transition-colors duration-200 text-center"
                    >
                        Back
                    </a>
                </div>

                <!-- Register Link -->
                <div class="text-center mt-4">
                    <a
                        href="{{ route('register') }}"
                        class="text-blue-100 hover:text-white text-sm underline transition-colors"
                    >
                        Don't Have An Account?
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
