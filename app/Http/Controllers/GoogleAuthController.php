<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

/**
 * "Continue with Google". Client ID / secret are entered by the admin in Settings → Google login.
 */
class GoogleAuthController extends Controller
{
    public static function enabled(): bool
    {
        return Setting::flag('google_login_enabled') && Setting::get('google_client_id') && Setting::get('google_client_secret');
    }

    private function configure(): void
    {
        config(['services.google' => [
            'client_id' => Setting::get('google_client_id'),
            'client_secret' => Setting::get('google_client_secret'),
            'redirect' => route('auth.google.callback'),
        ]]);
    }

    public function redirect()
    {
        abort_unless(self::enabled(), 404);
        $this->configure();

        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request)
    {
        abort_unless(self::enabled(), 404);
        $this->configure();

        try {
            $g = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            Log::warning('Google login failed', ['error' => $e->getMessage()]);

            return redirect()->route('login')->withErrors(['login' => 'Google sign-in was cancelled or failed. Please try again.']);
        }

        $user = User::where('google_id', $g->getId())->first()
            ?? User::where('email', $g->getEmail())->first();

        if ($user) {
            $user->forceFill(['google_id' => $g->getId(), 'avatar' => $g->getAvatar()])->save();
        } else {
            $user = User::create([
                'name' => $g->getName() ?: $g->getNickname() ?: 'Hiker',
                'email' => $g->getEmail(),
                'role' => 'customer',
            ]);
            $user->forceFill(['google_id' => $g->getId(), 'avatar' => $g->getAvatar(), 'email_verified_at' => now()])->save();
        }

        $orders = session('my_orders', []);
        Auth::login($user, true);
        $request->session()->regenerate();
        if ($orders) {
            Order::whereIn('number', $orders)->whereNull('user_id')->update(['user_id' => $user->id]);
        }

        if (! $user->phone) {
            return redirect()->route('account.profile')->with('success', 'Welcome! Add your phone number so we can SMS your bookings and WhatsApp group links.');
        }

        return redirect()->intended($user->isAdmin() ? route('admin.dashboard') : route('account'));
    }
}
