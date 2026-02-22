<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Mail\MagicLinkMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use Inertia\Response;

class MagicLinkController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Auth/MagicLink', [
            'status' => session('status'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|string|lowercase|email|max:255',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user) {
            $token = $user->generateMagicLinkToken();
            Mail::to($user->email)->send(new MagicLinkMail($user, $token));
        }

        // Always show success to prevent email enumeration
        return back()->with('status', 'If an account exists with that email, we\'ve sent you a magic link.');
    }

    public function verify(Request $request, string $token): RedirectResponse
    {
        $user = User::findByMagicLinkToken($token);

        if (!$user) {
            return redirect()->route('login')
                ->with('status', 'This magic link is invalid or has expired. Please request a new one.');
        }

        $user->clearMagicLinkToken();

        Auth::login($user, true);

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
