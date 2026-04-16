<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'employee_number' => ['required', 'string', 'max:20'],
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'department' => ['required', 'in:Facilities,IT,LRC,Admission,SDAO,Marketing'],
            'profile_photo' => ['required','image','max:2048'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Default new users to 'Employee' role, but make the very first user an AssetOfficer (admin)
        $isFirst = User::count() === 0;
        $defaultRole = $isFirst ? 'AssetOfficer' : 'Employee';

        $data = [
            'employee_number' => $request->employee_number,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'department' => $request->department,
            'role' => $defaultRole,
            // store hashed password in password_hash column (migration uses this column)
            'password_hash' => Hash::make($request->password),
        ];

        // no legacy `name` fallback — first and last name are required

        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $data['profile_photo'] = $path;
        }

        $user = User::create($data);

        event(new Registered($user));

        Auth::login($user);

        // If this was the very first user, send them to the admin dashboard
        if ($isFirst) {
            return redirect()->route('admin_dashboard');
        }

        return redirect()->route('unit_head_dashboard');
    }
}
