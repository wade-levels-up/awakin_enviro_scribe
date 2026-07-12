<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class SessionsController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate form inputs
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'min:3'],
            'password' => ['required', 'string', Password::default()]
        ]);

        // Log the user in
        if (Auth::attempt($validated)) {
            // Ensure a fresh token is used each time, preventing stale tokens
            $request->session()->regenerate();
            return redirect('/dashboard');
        };

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records'
        ]);
    }
}
