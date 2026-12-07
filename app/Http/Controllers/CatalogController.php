<?php

namespace App\Http\Controllers;

use App\Models\Campsite;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Product;
use App\Models\Trip;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function shop(Request $request)
    {
        $q = Product::active()->where('is_for_sale', true)->with('category');
        $category = null;
        if ($slug = $request->get('category')) {
            $category = Category::where('slug', $slug)->first();
            $q->where('category_id', $category?->id);
        }
        if ($s = $request->get('q')) {
            $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('brand', 'like', "%$s%")->orWhere('summary', 'like', "%$s%"));
        }
        if ($level = $request->get('level')) {
            $q->where('level', $level);
        }
        if ($request->boolean('deals')) {
            $q->whereNotNull('compare_price')->whereColumn('compare_price', '>', 'price');
        }
        if (in_array($request->get('condition'), ['new', 'used'])) {
            $q->where('condition', $request->get('condition'));
        }
        if ($request->get('availability')) {
            $q->where('availability', $request->get('availability'));
        }
        match ($request->get('sort')) {
            'price_asc' => $q->orderBy('price'),
            'price_desc' => $q->orderByDesc('price'),
            'new' => $q->latest(),
            default => $q->orderByDesc('is_featured')->latest(),
        };

        return view('site.shop', [
            'products' => $q->paginate(12)->withQueryString(),
            'categories' => Category::withCount(['products' => fn ($p) => $p->where('is_active', true)])->orderBy('sort')->get(),
            'category' => $category,
        ]);
    }

    public function product(Product $product)
    {
        abort_unless($product->is_active, 404);

        return view('site.product', [
            'product' => $product->load('category'),
            'related' => Product::active()->where('category_id', $product->category_id)->where('id', '!=', $product->id)->take(4)->get(),
        ]);
    }

    public function rentals(Request $request)
    {
        $q = Product::active()->where('is_rentable', true)->with('category');
        if ($slug = $request->get('category')) {
            $q->whereHas('category', fn ($c) => $c->where('slug', $slug));
        }

        return view('site.rentals', [
            'products' => $q->orderBy('rent_price_per_day')->paginate(12)->withQueryString(),
            'categories' => Category::whereHas('products', fn ($p) => $p->where('is_rentable', true))->orderBy('sort')->get(),
        ]);
    }

    public function trips(Request $request)
    {
        $q = Trip::active()->with('destination', 'club');
        foreach (['type', 'difficulty'] as $f) {
            if ($v = $request->get($f)) {
                $q->where($f, $v);
            }
        }
        if ($d = $request->get('destination')) {
            $q->whereHas('destination', fn ($w) => $w->where('slug', $d));
        }
        if ($request->get('when') !== 'all') {
            $q->upcoming();
        }

        return view('site.trips', [
            'trips' => $q->orderByRaw('start_date is null')->orderBy('start_date')->paginate(12)->withQueryString(),
            'destinations' => Destination::orderBy('name')->get(),
        ]);
    }

    public function trip(Trip $trip)
    {
        abort_unless($trip->is_active, 404);
        $trip->load('destination', 'club');

        return view('site.trip', [
            'trip' => $trip,
            'gear' => Product::active()->where(fn ($q) => $q->where('is_rentable', true)->orWhere('is_featured', true))->take(4)->get(),
            'more' => Trip::active()->upcoming()->where('id', '!=', $trip->id)->take(3)->get(),
        ]);
    }

    /** Six-month expedition calendar built from departures (and single-date trips). */
    public function calendar(Request $request)
    {
        $months = (int) min(12, max(1, $request->integer('months', 6)));

        return view('site.calendar', [
            'groups' => collect($this->calendarEntries($request, $months))->groupBy(fn ($e) => $e['date']->format('F Y')),
            'destinations' => Destination::orderBy('name')->get(),
            'months' => $months,
        ]);
    }

    /** iCalendar feed: all upcoming departures, or one trip with ?trip=slug. */
    public function ics(Request $request)
    {
        $entries = $this->calendarEntries($request, 12);
        $site = \App\Models\Setting::get('site_name', 'Tefxia Outdoors');
        $esc = fn ($s) => str_replace([',', ';', "\n"], ['\,', '\;', '\n'], (string) $s);
        $lines = ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//'.$site.'//Trips//EN', 'CALSCALE:GREGORIAN', 'X-WR-CALNAME:'.$esc($site.' trips')];
        foreach ($entries as $e) {
            $end = ($e['end'] ?? $e['date'])->copy()->addDay();
            $lines[] = 'BEGIN:VEVENT';
            $lines[] = 'UID:'.$e['uid'].'@'.parse_url(config('app.url'), PHP_URL_HOST);
            $lines[] = 'DTSTAMP:'.now()->utc()->format('Ymd\THis\Z');
            $lines[] = 'DTSTART;VALUE=DATE:'.$e['date']->format('Ymd');
            $lines[] = 'DTEND;VALUE=DATE:'.$end->format('Ymd');
            $lines[] = 'SUMMARY:'.$esc($e['trip']->title);
            $lines[] = 'DESCRIPTION:'.$esc(($e['trip']->summary ?? '').' Book: '.$e['url']);
            $lines[] = 'LOCATION:'.$esc($e['trip']->meeting_point ?? $e['trip']->destination?->name ?? 'Uganda');
            $lines[] = 'URL:'.$e['url'];
            $lines[] = 'END:VEVENT';
        }
        $lines[] = 'END:VCALENDAR';

        return response(implode("\r\n", $lines)."\r\n", 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'inline; filename="'.\Illuminate\Support\Str::slug($site).'-trips.ics"',
        ]);
    }

    private function calendarEntries(Request $request, int $months): array
    {
        $until = today()->addMonths($months);
        $q = Trip::active()->with('destination', 'departures', 'packages');
        foreach (['type', 'difficulty'] as $f) {
            if ($v = $request->get($f)) {
                $q->where($f, $v);
            }
        }
        if ($d = $request->get('destination')) {
            $q->whereHas('destination', fn ($w) => $w->where('slug', $d));
        }
        if ($slug = $request->get('trip')) {
            $q->where('slug', $slug);
        }

        $entries = [];
        foreach ($q->get() as $trip) {
            if ($trip->departures->count()) {
                foreach ($trip->openDepartures() as $dep) {
                    if ($dep->start_date->gt($until)) {
                        continue;
                    }
                    $entries[] = ['trip' => $trip, 'departure' => $dep, 'date' => $dep->start_date, 'end' => $dep->end_date,
                        'left' => $dep->seatsLeft(), 'bookable' => $dep->isBookable(), 'price' => $trip->activePackages()->count() ? (int) $trip->activePackages()->map(fn ($p) => $trip->priceFor('eac', $dep, $p))->min() : $trip->priceFor('eac', $dep),
                        'uid' => 'dep-'.$dep->id, 'url' => route('trip', ['trip' => $trip, 'dep' => $dep->id]).'#book'];
                }
            } elseif ($trip->start_date && $trip->start_date->between(today(), $until)) {
                $entries[] = ['trip' => $trip, 'departure' => null, 'date' => $trip->start_date, 'end' => $trip->end_date,
                    'left' => $trip->seatsLeft(), 'bookable' => $trip->isBookable(), 'price' => $trip->price,
                    'uid' => 'trip-'.$trip->id, 'url' => route('trip', $trip).'#book'];
            }
        }

        return collect($entries)->sortBy(fn ($e) => $e['date']->timestamp)->values()->all();
    }

    /** Tefxia Safaris: safari and gorilla trips. */
    public function safaris()
    {
        return $this->collection('safaris', ['safari', 'gorilla'], 'page_safaris');
    }

    /** Tefxia Hikes: day hikes, multi-day hikes and mountain expeditions. */
    public function hikes()
    {
        return $this->collection('hikes', ['hike', 'day_trip', 'expedition', 'camping'], 'page_hikes');
    }

    private function collection(string $key, array $types, string $section)
    {
        $trips = Trip::active()->upcoming()->whereIn('type', $types)->with('destination', 'packages', 'departures')
            ->orderByDesc('is_featured')->orderBy('start_date')->get();
        $destinations = Destination::whereHas('trips', fn ($t) => $t->whereIn('type', $types)->where('is_active', true))
            ->withCount('trips')->get();

        return view('site.collection', compact('key', 'trips', 'destinations', 'section', 'types'));
    }

    public function campsites()
    {
        return view('site.campsites', ['campsites' => Campsite::active()->with('destination')->get()]);
    }

    public function campsite(Campsite $campsite)
    {
        abort_unless($campsite->is_active, 404);

        return view('site.campsite', [
            'campsite' => $campsite->load('destination'),
            'rentals' => Product::active()->where('is_rentable', true)->take(4)->get(),
        ]);
    }
}
