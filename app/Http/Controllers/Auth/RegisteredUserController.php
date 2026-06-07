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
            'name' => ['required', 'string', 'max:255'],
            'invite_code' => ['required', 'string'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $university = \App\Models\University::where('invite_code', $request->invite_code)->first();
        if (! $university) {
            return back()->withErrors(['invite_code' => 'Invalid invite code.']);
        }

        $user = User::create([
            'university_id' => $university->id,
            'anonymous_token' => 'anon#' . substr(str()->uuid(), 0, 6),
            'name' => $request->name,
            'password' => Hash::make($request->password),
            'credits' => 3,
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect('/dashboard');
    }
}
