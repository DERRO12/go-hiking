<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $orders = $user->orders()->with('items')->latest()->get();

        $tripItems = OrderItem::whereIn('order_id', $orders->where('payment_status', 'paid')->pluck('id'))
            ->whereIn('kind', ['trip', 'campsite'])->get();
        $upcoming = $tripItems->filter(fn ($i) => ! $i->start_date || $i->start_date->isFuture() || $i->start_date->isToday());

        return view('account.dashboard', [
            'user' => $user,
            'orders' => $orders,
            'upcoming' => $upcoming,
            'groupLinks' => $orders->flatMap(fn (Order $o) => $o->groupLinks())->unique('link')->values(),
            'spent' => $orders->where('payment_status', 'paid')->sum('total'),
            'activeRentals' => $orders->where('payment_status', 'paid')->flatMap->items->where('kind', 'rental')
                ->filter(fn ($i) => $i->end_date && $i->end_date->gte(today())),
            'suggested' => Trip::active()->upcoming()->orderBy('start_date')->take(3)->get(),
        ]);
    }

    public function profile(Request $request)
    {
        return view('account.profile', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:20', Rule::unique('users')->ignore($user->id)],
            'current_password' => $user->password ? 'nullable|required_with:password|current_password' : 'nullable',
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);
        $user->fill(collect($data)->only('name', 'email', 'phone')->all());
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        return back()->with('success', 'Profile saved.');
    }
}
