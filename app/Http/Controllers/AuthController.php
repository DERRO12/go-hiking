<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);
        $login = trim($data['login']);
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : (preg_match('/^\+?[\d\s-]{7,}$/', $login) ? 'phone' : 'username');
        $data['login'] = $login;

        if (! Auth::attempt([$field => $data['login'], 'password' => $data['password']], $request->boolean('remember'))) {
            return back()->withErrors(['login' => 'Those details do not match our records.'])->onlyInput('login');
        }
        $request->session()->regenerate();
        $this->claimGuestOrders($request);

        return redirect()->intended(Auth::user()->isAdmin() ? route('admin.dashboard') : route('account'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160|unique:users,email',
            'phone' => 'required|string|min:9|max:20|unique:users,phone',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);
        $orders = session('my_orders', []);
        $user = User::create($data + ['role' => 'customer']);
        Auth::login($user);
        $request->session()->regenerate();
        session(['my_orders' => $orders]);
        $this->claimGuestOrders($request);

        return redirect()->route('account')->with('success', 'Welcome to '.\App\Models\Setting::get('site_name', 'Salama Trail').', '.$user->name.'!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function claimGuestOrders(Request $request): void
    {
        $numbers = session('my_orders', []);
        if ($numbers) {
            Order::whereIn('number', $numbers)->whereNull('user_id')->update(['user_id' => $request->user()->id]);
        }
    }
}
