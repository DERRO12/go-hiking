<?php

namespace App\Http\Controllers;

use App\Models\DiscountCode;
use App\Services\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Cart $cart)
    {
        return view('site.cart', $cart->totals());
    }

    public function add(Request $request, Cart $cart)
    {
        $data = $request->validate([
            'kind' => 'required|in:gear,rental,trip,campsite',
            'id' => 'required|integer',
            'qty' => 'nullable|integer|min:1|max:50',
            'start' => 'nullable|required_if:kind,rental,campsite|date|after_or_equal:today',
            'end' => 'nullable|required_if:kind,rental,campsite|date|after:start',
            'size' => 'nullable|string|max:20',
        ]);

        $extra = $request->validate([
            'departure' => 'nullable|integer',
            'tier' => 'nullable|in:eac,fr,fnr',
            'variant' => 'nullable|integer',
        ]);

        if (in_array($data['kind'], ['gear', 'rental'])) {
            $product = \App\Models\Product::with('variants')->find($data['id']);
            if ($product && $product->hasVariants()) {
                $variant = $product->variants->where('is_active', true)->firstWhere('id', (int) ($extra['variant'] ?? 0));
                if (! $variant) {
                    return back()->withErrors(['variant' => 'Please choose '.collect($product->options)->pluck('name')->map(fn ($n) => strtolower($n))->implode(' and ').' first.']);
                }
                if ($data['kind'] === 'gear' && ! $variant->isBuyable()) {
                    return back()->withErrors(['variant' => $variant->label.' is sold out. Please pick another option.']);
                }
            } else {
                $extra['variant'] = null;
            }
        }

        if ($data['kind'] === 'trip') {
            $trip = \App\Models\Trip::with('departures')->find($data['id']);
            if (! $trip || ! $trip->isBookable()) {
                return back()->withErrors(['qty' => 'Bookings for this trip are closed.']);
            }
            $dep = null;
            if ($trip->departures->count()) {
                $dep = $trip->departures->firstWhere('id', (int) ($extra['departure'] ?? 0)) ?? $trip->nextDeparture();
                if (! $dep || ! $dep->isBookable()) {
                    return back()->withErrors(['qty' => 'That departure date is full or closed. Please pick another date.']);
                }
                $extra['departure'] = $dep->id;
            }
            $left = $dep ? $dep->seatsLeft() : $trip->seatsLeft();
            if (($data['qty'] ?? 1) > $left) {
                return back()->withErrors(['qty' => 'Only '.$left.' seats left on this date.']);
            }
            $packages = $trip->activePackages();
            if ($packages->count()) {
                $pkg = $packages->firstWhere('id', (int) $request->input('package'));
                if (! $pkg) {
                    return back()->withErrors(['package' => 'Please choose a package for this trip.']);
                }
                $pLeft = $pkg->seatsLeftOn($dep);
                if ($pLeft !== null && ($data['qty'] ?? 1) > $pLeft) {
                    return back()->withErrors(['package' => $pLeft ? 'Only '.$pLeft.' '.$pkg->name.' places left on this date.' : $pkg->name.' is full on this date. Try another package.']);
                }
                $extra['package'] = $pkg->id;
            }
        }

        $opts = array_filter([
            'start' => $data['start'] ?? null,
            'end' => $data['end'] ?? null,
            'size' => $data['size'] ?? null,
            'variant' => $extra['variant'] ?? null,
            'package' => $extra['package'] ?? null,
            'departure' => $extra['departure'] ?? null,
            'tier' => $data['kind'] === 'trip' ? ($extra['tier'] ?? null) : null,
        ]);
        $cart->add($data['kind'], (int) $data['id'], (int) ($data['qty'] ?? 1), $opts);

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout');
        }

        return redirect()->route('cart')->with('success', 'Added to your bag.');
    }

    public function update(Request $request, Cart $cart)
    {
        foreach ((array) $request->input('qty', []) as $key => $qty) {
            $cart->update($key, (int) $qty);
        }

        return back()->with('success', 'Bag updated.');
    }

    public function remove(Request $request, Cart $cart)
    {
        $cart->remove((string) $request->input('key'));

        return back();
    }

    public function applyCode(Request $request, Cart $cart)
    {
        $code = strtoupper(trim((string) $request->input('code')));
        if ($code === '') {
            $cart->setCode(null);

            return back()->with('success', 'Code removed.');
        }
        $dc = DiscountCode::whereRaw('upper(code) = ?', [$code])->first();
        if (! $dc || ! $dc->isUsable()) {
            return back()->withErrors(['code' => 'That code is not valid or has expired.']);
        }
        $cart->setCode($dc->code);
        $discount = $dc->discountFor($cart->lines());
        $msg = $discount > 0
            ? 'Code applied: '.$dc->label().($dc->club ? ', courtesy of '.$dc->club->name : '').'.'
            : 'Code saved, but nothing in your bag qualifies yet'.($dc->min_order ? ' (minimum UGX '.number_format($dc->min_order).')' : '').'.';

        return back()->with('success', $msg);
    }
}
