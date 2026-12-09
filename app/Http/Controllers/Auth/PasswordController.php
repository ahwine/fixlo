<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\UserNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        UserNotificationService::notifyUser(
            $request->user(),
            'Kata Sandi Keamanan Diperbarui',
            'Kata sandi akun Fixlo kamu baru saja diperbarui.',
            'success',
            'security',
            route('profile.edit', absolute: false),
            'Cek Keamanan'
        );

        return back()->with('status', 'password-updated');
    }
}
