<?php

namespace App\Http\Controllers;

use App\Models\Campsite;
use App\Models\Category;
use App\Models\Club;
use App\Models\ContactMessage;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Subscriber;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\Trip;
use App\Services\SmsService;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        return view('site.home', [
            'trips' => Trip::active()->upcoming()->with('destination')->orderByDesc('is_featured')->orderBy('start_date')->take(6)->get(),
            'products' => Product::active()->where('is_for_sale', true)->orderByDesc('is_featured')->latest()->take(4)->get(),
            'rentals' => Product::active()->where('is_rentable', true)->take(4)->get(),
            'categories' => Category::withCount('products')->orderBy('sort')->get(),
            'destinations' => Destination::withCount('trips')->orderByDesc('is_featured')->take(5)->get(),
            'campsites' => Campsite::active()->orderByDesc('is_featured')->take(3)->get(),
            'testimonials' => Testimonial::where('is_active', true)->latest()->take(6)->get(),
            'posts' => Post::published()->take(3)->get(),
            'clubs' => Club::where('is_active', true)->take(8)->get(),
            'peaks' => Destination::whereNotNull('altitude')->withCount('trips')->with(['trips' => fn ($t) => $t->active()->select('id', 'destination_id', 'difficulty')])->get()
                ->map(fn ($d) => tap($d, fn ($d) => $d->metres = (int) preg_replace('/\D/', '', $d->altitude)))
                ->filter(fn ($d) => $d->metres > 0)->sortBy('metres')->values(),
            'vehicles' => \App\Models\Vehicle::orderBy('sort')->take(3)->get(),
            'slides' => \App\Models\HeroSlide::where('is_active', true)->orderBy('sort')->orderBy('id')->get(),
            'safariDestinations' => Destination::whereHas('trips', fn ($t) => $t->whereIn('type', ['safari', 'gorilla'])->where('is_active', true))->get(),
            'safariTrips' => Trip::active()->upcoming()->whereIn('type', ['safari', 'gorilla'])->take(4)->get(),
            'hikeTrips' => Trip::active()->upcoming()->whereIn('type', ['hike', 'day_trip', 'expedition', 'camping'])->with(['departures', 'packages'])->orderBy('start_date')->take(6)->get(),
            'stats' => [
                'trips' => Trip::count(),
                'products' => Product::count(),
                'clubs' => Club::count(),
            ],
        ]);
    }

    public function about()
    {
        return view('site.about', [
            'team' => TeamMember::orderBy('sort')->get(),
            'testimonials' => Testimonial::where('is_active', true)->latest()->take(3)->get(),
            'page' => Page::where('slug', 'about')->first(),
        ]);
    }

    public function contact()
    {
        return view('site.contact');
    }

    public function contactStore(Request $request, SmsService $sms)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'nullable|email|max:160',
            'phone' => 'nullable|string|max:30',
            'subject' => 'nullable|string|max:160',
            'message' => 'required|string|max:5000',
        ]);
        ContactMessage::create($data);
        $sms->notifyAdmin('New website enquiry from '.$data['name'].' '.($data['phone'] ?? '').': '.mb_substr($data['message'], 0, 100));

        return back()->with('success', 'Thanks, your message is in. We usually reply within a few hours.');
    }

    public const ACTIVITY_TYPES = [
        'general' => 'General question',
        'private_trip' => 'Private / custom expedition',
        'group' => 'Group booking',
        'corporate' => 'Corporate trip / team building',
        'vehicle' => 'Vehicle hire',
        'gear' => 'Gear sourcing / bulk order',
        'gorilla' => 'Gorilla permits',
    ];

    public function inquire(Request $request)
    {
        return view('site.inquire', [
            'trips' => \App\Models\Trip::active()->orderBy('title')->pluck('title'),
            'vehicles' => \App\Models\Vehicle::orderBy('sort')->pluck('name'),
        ]);
    }

    public function inquireStore(Request $request, SmsService $sms)
    {
        $data = $request->validate([
            'activity_type' => 'required|in:'.implode(',', array_keys(self::ACTIVITY_TYPES)),
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160',
            'phone' => 'nullable|string|max:30',
            'preferred_date' => 'nullable|date|after_or_equal:today',
            'group_size' => 'nullable|integer|min:1|max:500',
            'related' => 'nullable|string|max:160',
            'message' => 'required|string|max:5000',
        ]);
        $ref = 'GH-Q'.now()->format('ymd').strtoupper(\Illuminate\Support\Str::random(4));
        ContactMessage::create($data + [
            'reference' => $ref,
            'subject' => self::ACTIVITY_TYPES[$data['activity_type']].(! empty($data['related']) ? ': '.$data['related'] : ''),
            'status' => 'new',
        ]);

        $sms->notifyAdmin("New enquiry {$ref} ({$data['activity_type']}) from {$data['name']} ".($data['phone'] ?? '').(! empty($data['group_size']) ? ", group of {$data['group_size']}" : '').'.');
        if (! empty($data['phone'])) {
            $sms->send($data['phone'], \App\Models\Setting::get('site_name', 'Tefxia Outdoors').": thanks {$data['name']}, we got your enquiry. Ref {$ref}. We reply within 24 hours.");
        }

        return back()->with('success', "Thanks! Your reference is {$ref}. We'll get back to you within 24 hours.");
    }

    public function vehicles()
    {
        return view('site.vehicles', ['vehicles' => \App\Models\Vehicle::orderBy('sort')->get()]);
    }

    public function faq()
    {
        return view('site.faq', ['groups' => Faq::orderBy('sort')->get()->groupBy('group')]);
    }

    public function gallery()
    {
        return view('site.gallery', ['items' => GalleryItem::orderBy('sort')->latest()->get()]);
    }

    public function page(Page $page)
    {
        return view('site.page', compact('page'));
    }

    public function partners()
    {
        return view('site.partners', ['clubs' => Club::where('is_active', true)->get()]);
    }

    public function partnerApply(Request $request, SmsService $sms)
    {
        $data = $request->validate([
            'club' => 'required|string|max:120',
            'name' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email',
            'members' => 'nullable|string|max:20',
            'message' => 'nullable|string|max:3000',
        ]);
        ContactMessage::create([
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'],
            'subject' => 'Club partnership: '.$data['club'],
            'message' => 'Club: '.$data['club']."\nMembers: ".($data['members'] ?? '-')."\n\n".($data['message'] ?? ''),
        ]);
        $sms->notifyAdmin('Club partnership request: '.$data['club'].' ('.$data['name'].' '.$data['phone'].')');

        return back()->with('success', 'Thanks! We will call you to set up your club code and commission.');
    }

    public function blog(Request $request)
    {
        $q = Post::published();
        if ($c = $request->get('category')) {
            $q->where('category', $c);
        }

        return view('site.blog', [
            'posts' => $q->paginate(9)->withQueryString(),
            'categories' => Post::published()->whereNotNull('category')->distinct()->pluck('category'),
        ]);
    }

    public function post(Post $post)
    {
        abort_unless($post->is_published, 404);

        return view('site.post', [
            'post' => $post,
            'more' => Post::published()->where('id', '!=', $post->id)->take(3)->get(),
        ]);
    }

    public function destinations()
    {
        return view('site.destinations', ['destinations' => Destination::withCount(['trips', 'campsites'])->get()]);
    }

    public function destination(Destination $destination)
    {
        return view('site.destination', [
            'destination' => $destination,
            'trips' => $destination->trips()->active()->get(),
            'campsites' => $destination->campsites()->active()->get(),
        ]);
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate(['contact' => 'required|string|max:160']);
        $isEmail = filter_var($data['contact'], FILTER_VALIDATE_EMAIL);
        Subscriber::firstOrCreate($isEmail ? ['email' => $data['contact']] : ['phone' => $data['contact']]);

        return back()->with('success', 'You are on the list. First-hike tips and trip drops are coming your way.');
    }
}
