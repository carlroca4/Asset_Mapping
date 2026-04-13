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
            <form method="POST" action="{{ route('register') }}" class="space-y-5" enctype="multipart/form-data">
                @csrf

                <!-- First & Last Name (required) -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="first_name" class="block text-white text-sm font-medium mb-2">First name <span class="text-red-300">*</span></label>
                        <input id="first_name" name="first_name" value="{{ old('first_name') }}" required autofocus class="w-full px-4 py-2 rounded-md border-0 focus:outline-none focus:ring-2 focus:ring-yellow-400" />
                        @error('first_name')<span class="text-red-300 text-xs mt-1 block">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label for="last_name" class="block text-white text-sm font-medium mb-2">Last name <span class="text-red-300">*</span></label>
                        <input id="last_name" name="last_name" value="{{ old('last_name') }}" required class="w-full px-4 py-2 rounded-md border-0 focus:outline-none focus:ring-2 focus:ring-yellow-400" />
                        @error('last_name')<span class="text-red-300 text-xs mt-1 block">{{ $message }}</span>@enderror
                    </div>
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
                    <label for="department" class="block text-white text-sm font-medium mb-2">Department <span class="text-red-300">*</span></label>
                    <select id="department" name="department" required class="w-full px-4 py-2 rounded-md border-0 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        <option value="">Select department</option>
                        <option value="Facilities" {{ old('department')=='Facilities' ? 'selected' : '' }}>Facilities</option>
                        <option value="IT" {{ old('department')=='IT' ? 'selected' : '' }}>IT</option>
                        <option value="LRC" {{ old('department')=='LRC' ? 'selected' : '' }}>LRC</option>
                        <option value="Admission" {{ old('department')=='Admission' ? 'selected' : '' }}>Admission</option>
                        <option value="SDAO" {{ old('department')=='SDAO' ? 'selected' : '' }}>SDAO</option>
                        <option value="Marketing" {{ old('department')=='Marketing' ? 'selected' : '' }}>Marketing</option>
                    </select>
                    @error('department')
                        <span class="text-red-300 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Employee Number -->
                <div>
                    <label for="employee_number" class="block text-white text-sm font-medium mb-2">Employee Number <span class="text-red-300">*</span></label>
                    <input
                        id="employee_number"
                        type="text"
                        name="employee_number"
                        value="{{ old('employee_number') }}"
                        required
                        class="w-full px-4 py-2 rounded-md border-0 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    />
                    @error('employee_number')
                        <span class="text-red-300 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                

                <!-- Profile Photo -->
                <div>
                    <label for="profile_photo" class="block text-white text-sm font-medium mb-2">Profile photo <span class="text-red-300">*</span></label>
                    <input id="profile_photo" type="file" name="profile_photo" accept="image/*" required class="w-full" />
                    @error('profile_photo')<span class="text-red-300 text-xs mt-1 block">{{ $message }}</span>@enderror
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
