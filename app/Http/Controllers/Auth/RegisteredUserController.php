<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View | RedirectResponse
    {
        $setting = SystemSetting::first();
        if ($setting?->registration === 'off') {
            return view('backend.layout.error.notfound');
        } elseif ($setting?->registration === 'on') {
            return view('auth.register');
        } else {
            return redirect()->back()->with('t-error', 'Registration is disabled');
        }
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Check if the email belongs to a banned user
        if (User::where('email', $request->email)->where('is_banned', true)->exists()) {
            return redirect()->back()->with('t-error', 'This email is associated with a banned account.')->withInput();
        }

        try {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => '01' . rand(3, 9) . rand(10000000, 99999999),
                'password' => Hash::make($request->password),
                'status'   => 'active',
                'is_banned' => false,
            ]);

            event(new Registered($user));

            Auth::login($user);

            return redirect(route('dashboard', absolute: false))->with('success', 'Registration successful!');
        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', 'Registration failed: ' . $e->getMessage())->withInput();
        }
    }
}