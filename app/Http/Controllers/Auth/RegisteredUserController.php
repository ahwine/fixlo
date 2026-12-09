<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserNotificationService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

class RegisteredUserController extends Controller
{
    /**
     * Redirect standalone /register visits back to a public page with the Authentication Drawer open.
     */
    public function create(Request $request): RedirectResponse
    {
        $request->session()->reflash();

        return redirect()
            ->to($this->resolvePublicDrawerHost($request))
            ->with('auth_drawer', 'register');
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
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        UserNotificationService::notifyUser(
            $user,
            'Selamat Datang di Fixlo',
            'Akunmu telah aktif. Simpan panduan servis favorit, rekam jejak pemeriksaan gejala, atau bagikan panduan perbaikan komunitas.',
            'success',
            'welcome',
            route('guides.index', absolute: false),
            'Jelajahi Panduan'
        );

        $fallback = $this->sanitizeRedirectPath($request->input('redirect_to'))
            ?? route('dashboard', absolute: false);

        return redirect()->intended($fallback)->with('success', 'Pendaftaran berhasil. Selamat datang di Fixlo, '.$user->name.'!');
    }

    private function resolvePublicDrawerHost(Request $request): string
    {
        $previous = url()->previous();
        $parsed = is_string($previous) ? parse_url($previous) : false;

        if (! is_array($parsed)) {
            return route('home', absolute: false);
        }

        if (isset($parsed['host']) && strcasecmp($parsed['host'], $request->getHost()) !== 0) {
            return route('home', absolute: false);
        }

        $path = $parsed['path'] ?? '/';
        $query = isset($parsed['query']) && $parsed['query'] !== '' ? '?'.$parsed['query'] : '';
        $candidate = $this->sanitizeRedirectPath($path.$query);

        if ($candidate === null || $this->isProtectedPath($path)) {
            return route('home', absolute: false);
        }

        return $candidate;
    }

    private function sanitizeRedirectPath(mixed $candidate): ?string
    {
        if (! is_string($candidate) || $candidate === '') {
            return null;
        }

        if (! str_starts_with($candidate, '/') || str_starts_with($candidate, '//') || str_starts_with($candidate, '/\\')) {
            return null;
        }

        $parsed = parse_url($candidate);
        if (! is_array($parsed) || isset($parsed['scheme']) || isset($parsed['host'])) {
            return null;
        }

        $path = $parsed['path'] ?? '/';
        foreach (['/login', '/register', '/logout', '/forgot-password', '/reset-password'] as $disallowed) {
            if ($path === $disallowed || str_starts_with($path, $disallowed.'/')) {
                return null;
            }
        }

        return $candidate;
    }

    private function isProtectedPath(string $path): bool
    {
        foreach (['/dashboard', '/admin', '/profile', '/community/guides', '/verify-email', '/confirm-password'] as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix.'/')) {
                return true;
            }
        }

        return false;
    }
}
