<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Redirect standalone /login visits back to a public page with the Authentication Drawer open.
     */
    public function create(Request $request): RedirectResponse
    {
        $request->session()->reflash();

        return redirect()
            ->to($this->resolvePublicDrawerHost($request))
            ->with('auth_drawer', 'login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $fallback = $this->sanitizeRedirectPath($request->input('redirect_to'))
            ?? route('dashboard', absolute: false);

        return redirect()->intended($fallback);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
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
