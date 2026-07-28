<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class AuthController extends Controller
{
    public function login()
    {
        return $this->loginCustomer();
    }

    public function loginCustomer()
    {
        return view('auth.login-customer', [
            'provider' => $this->provider(),
        ]);
    }

    public function loginAdmin()
    {
        return view('auth.login-admin', [
            'provider' => $this->provider(),
        ]);
    }

    public function redirect(Request $request): RedirectResponse
    {
        $provider = $this->provider();
        if (! $this->providerIsConfigured($provider)) {
            return redirect()->route('login')->withErrors('Konfigurasi OAuth Google belum lengkap di .env. Anda dapat menggunakan opsi Demo Access di bawah ini untuk menguji aplikasi.');
        }

        if ($target = $request->query('target')) {
            session(['auth_target_section' => $target]);
        }

        return Socialite::driver($provider)->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        $provider = $this->provider();
        if (! $this->providerIsConfigured($provider)) {
            return redirect()->route('login')->withErrors('Konfigurasi OAuth Google belum lengkap di .env.');
        }

        try {
            $oauthUser = Socialite::driver($provider)->stateless()->user();
        } catch (\Throwable $e) {
            try {
                $oauthUser = Socialite::driver($provider)->user();
            } catch (\Throwable $ex) {
                return redirect()->route('login')->withErrors('Gagal memverifikasi login Google OAuth: ' . $ex->getMessage());
            }
        }

        $user = User::query()
            ->where(function ($q) use ($provider, $oauthUser) {
                $q->where('oauth_provider', $provider)
                  ->where('oauth_id', $oauthUser->getId());
            })
            ->orWhere('email', $oauthUser->getEmail())
            ->first();

        $avatarUrl = $oauthUser->getAvatar() ? \Illuminate\Support\Str::limit($oauthUser->getAvatar(), 2000, '') : null;

        $target = session()->pull('auth_target_section', 'internal');
        $desiredRole = $target === 'customer' ? 'customer' : 'admin';

        if ($user) {
            $user->update([
                'oauth_provider' => $provider,
                'oauth_id' => $oauthUser->getId(),
                'name' => $oauthUser->getName() ?: $oauthUser->getNickname() ?: $oauthUser->getEmail(),
                'avatar' => $avatarUrl,
                'email_verified_at' => $user->email_verified_at ?? now(),
                'role' => $desiredRole,
            ]);
        } else {
            $user = User::create([
                'name' => $oauthUser->getName() ?: $oauthUser->getNickname() ?: $oauthUser->getEmail(),
                'email' => $oauthUser->getEmail(),
                'avatar' => $avatarUrl,
                'oauth_provider' => $provider,
                'oauth_id' => $oauthUser->getId(),
                'role' => $desiredRole,
                'email_verified_at' => now(),
            ]);
        }

        Auth::login($user, remember: true);

        $redirect = $user->isCustomer() ? route('ecommerce.index') : route('inventory.index');

        return redirect()->to($redirect)->with('status', 'Berhasil masuk dengan Google OAuth.');
    }

    public function demoLogin(Request $request): RedirectResponse
    {
        $section = $request->input('section', 'internal');
        $role = $section === 'customer' ? 'customer' : 'admin';

        $email = $section === 'customer' ? 'customer@example.com' : 'admin@inventorysepatu.local';
        $name = $section === 'customer' ? 'Pelanggan Demo (Section Customer)' : 'Admin Staff (Section Internal)';

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'oauth_provider' => 'demo',
                'oauth_id' => 'demo-' . $section,
                'role' => $role,
                'email_verified_at' => now(),
            ]
        );

        $user->update(['role' => $role]);

        Auth::login($user, remember: true);

        if ($user->isCustomer()) {
            return redirect()->route('ecommerce.index')->with('status', 'Masuk sebagai Customer (E-Commerce User).');
        }

        return redirect()->route('inventory.index')->with('status', 'Masuk sebagai Staff/Admin (Halaman Inventori).');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda berhasil keluar.');
    }

    private function provider(): string
    {
        return config('services.oauth.provider', 'google');
    }

    private function providerIsConfigured(string $provider): bool
    {
        return $provider === 'google'
            && filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'))
            && config('services.google.client_id') !== 'your_google_client_id_here';
    }
}
