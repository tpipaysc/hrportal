<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;


class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
   public function store(Request $request): RedirectResponse
{
    $request->validate([
        'email' => ['required', 'email'],
    ]);

    Log::info('Password reset requested', [
        'email' => $request->email,
        'ip' => $request->ip(),
    ]);

    try {
        $status = Password::sendResetLink(
            $request->only('email')
        );

        Log::info('Password reset link result', [
            'email' => $request->email,
            'status' => $status,
        ]);

    } catch (\Exception $e) {
        Log::error('Password reset mail failed', [
            'email' => $request->email,
            'error' => $e->getMessage(),
        ]);

        return back()->withErrors([
            'email' => 'Failed to send reset email. Try again later.'
        ]);
    }

    return $status == Password::RESET_LINK_SENT
        ? back()->with('status', __($status))
        : back()->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
}

}
