<?php

namespace App\Content;

use App\Models\Setting;

/**
 * Registry of every editable block of copy/media on the public site.
 * Values are stored in the settings table as "c.{section}.{field}"; defaults below are used until the admin edits them.
 * In titles, wrap words in [brackets] to set them in the italic serif accent.
 *
 * Field types: text, textarea, image, video, select, checkbox, list (one item per line), items (repeater: 'sub' => [key => label])
 */
class PageContent
{
    public static function sections(): array
    {
        $hero = fn (string $title, string $text, string $eyebrow = '') => [
            'eyebrow' => ['text', 'Small heading', $eyebrow],
            'title' => ['text', 'Title', $title],
            'text' => ['textarea', 'Intro text', $text],
            'image' => ['image', 'Background photo (optional)', null],
        ];

        return [
            // ================= HOME =================
            'home_hero' => ['page' => 'Home', 'label' => 'Hero', 'fields' => [
                'eyebrow' => ['text', 'Small heading', 'Salama Trail · Uganda'],
                'title' => ['text', 'Headline', 'Your next adventure [starts here].'],
                'text' => ['textarea', 'Intro text', "Quality camping and hiking gear at fair prices, weekend hire kits, and guided trips with Uganda's friendliest hiking clubs. No experience needed."],
                'bg_mode' => ['select', 'Background', 'slider', ['slider' => 'Auto-scrolling slides (edit under Content → Hero slides)', 'video' => 'Real video', 'image' => 'Real photo', 'scene' => '3D depth effect on the real photo/video']],
                'bg_image' => ['image', 'Background photo (when "Photo" is selected, also used as poster for video)', null],
                'bg_video' => ['video', 'Background video MP4/WebM (used for "Real video" and the 3D effect)', null],
                'overlay' => ['select', 'Darken background for readable text', 'medium', ['light' => 'Light', 'medium' => 'Medium', 'strong' => 'Strong']],
                'cta1_label' => ['text', 'Main button text', 'Shop the gear'],
                'cta1_link' => ['text', 'Main button link', '/shop'],
                'cta2_label' => ['text', 'Second button text', 'Find a hike'],
                'cta2_link' => ['text', 'Second button link', '/trips'],
                'meta' => ['items', 'Facts along the bottom', [['label' => 'Base', 'value' => 'Kampala'], ['label' => 'Delivery', 'value' => '7–10 days']], 'sub' => ['label' => 'Label', 'value' => 'Value']],
                'show_next_trip' => ['checkbox', 'Show the next trip in the facts', '1'],
                'scroll_label' => ['text', 'Scroll hint', 'Scroll into the forest'],
            ]],
            'home_tiles' => ['page' => 'Home', 'label' => 'Three tiles under the hero', 'fields' => [
                'show' => ['checkbox', 'Show this section', '1'],
                'tiles' => ['items', 'Tiles', [
                    ['label' => 'Shop outdoor gear', 'sub' => 'Salama Trail Gear', 'link' => '/shop', 'image' => '/images/photos/gear_tarp.jpg'],
                    ['label' => 'Book an adventure', 'sub' => 'Salama Trail Adventures', 'link' => '/hikes', 'image' => '/images/photos/trip_bunyonyi.jpg'],
                    ['label' => 'Plan a safari', 'sub' => 'Salama Trail Safaris', 'link' => '/safaris', 'image' => '/images/photos/dest_murchison.jpg'],
                ], 'sub' => ['label' => 'Label', 'sub' => 'Small label', 'link' => 'Link', 'image' => 'Image path or URL']],
            ]],
            'home_safaris' => ['page' => 'Home', 'label' => 'Uganda safaris section', 'fields' => [
                'show' => ['checkbox', 'Show this section', '1'],
                'eyebrow' => ['text', 'Small heading', 'Salama Trail Safaris'],
                'title' => ['text', 'Title', 'Uganda [safaris]'],
                'feature_title' => ['text', 'Feature card title', 'Uganda safaris'],
                'feature_text' => ['textarea', 'Feature card text', 'Bespoke safari planning and wildlife expeditions: Murchison Falls, Queen Elizabeth and the gorillas of Bwindi.'],
                'feature_image' => ['image', 'Feature card photo', '/images/photos/dest_qenp.jpg'],
                'button' => ['text', 'Button text', 'Explore safaris'],
            ]],
            'home_banner' => ['page' => 'Home', 'label' => 'Brand banner', 'fields' => [
                'show' => ['checkbox', 'Show this section', '1'],
                'image' => ['image', 'Banner image (wide)', '/images/salama/banner-highlands.jpg'],
                'link' => ['text', 'Link', '/hikes'],
                'alt' => ['text', 'Description for screen readers', "Salama Trail: beyond paths, into possibilities. Discover Uganda's highlands."],
            ]],
            'home_hikes' => ['page' => 'Home', 'label' => 'Uganda hikes section', 'fields' => [
                'show' => ['checkbox', 'Show this section', '1'],
                'eyebrow' => ['text', 'Small heading', 'Salama Trail Adventures'],
                'title' => ['text', 'Title', 'Uganda hikes'],
                'image' => ['image', 'Photo', '/images/photos/post_wear.jpg'],
                'image_label' => ['text', 'Label on the photo', 'Uganda hikes & trails'],
                'subtitle' => ['text', 'Sub-heading', 'Uganda hikes [& trails]'],
                'text' => ['textarea', 'Text', 'Guided trail hikes and mountain expeditions: Mount Elgon, the Rwenzoris, Sipi Falls and rainforest walks an hour from Kampala. Every level, honestly graded, with the right gear.'],
                'button' => ['text', 'Button text', 'Book a hike'],
            ]],
            'home_strip' => ['page' => 'Home', 'label' => 'Moving strip', 'fields' => [
                'show' => ['checkbox', 'Show this section', '1'],
                'items' => ['list', 'Messages (one per line)', "Pre-order gear, in hand in 7–10 days\nHire a full camping kit for the weekend\nPay with MTN or Airtel Mobile Money\nClub codes save your whole crew money\nBeginner-friendly trips every month"],
            ]],
            'home_promise' => ['page' => 'Home', 'label' => 'Why us', 'fields' => [
                'show' => ['checkbox', 'Show this section', '0'],
                'eyebrow' => ['text', 'Small heading', 'Why Salama Trail'],
                'title' => ['text', 'Title', 'Engineered for the wild. [Built for the journey.]'],
                'text' => ['textarea', 'Text', 'Most people join a hike through a friend and turn up in sneakers and a cotton tee. We fix that. We buy direct from the factories that make the big brands, so a proper rain jacket or tent costs a fraction of what Kampala shops charge.'],
                'link_label' => ['text', 'Link text', 'Read our story'],
                'link_url' => ['text', 'Link', '/about'],
                'pillars' => ['items', 'Reasons', [
                    ['title' => 'Sourced direct', 'text' => 'No middlemen re-selling Kenyan stock at three times the price. You pay for the gear, not the markup.'],
                    ['title' => 'Pre-order, low prices', 'text' => 'We keep stock lean and order what you need. Your gear lands in Kampala in 7–10 days.'],
                    ['title' => 'Try before you buy', 'text' => 'Not sure hiking is for you? Hire a full kit for the weekend, then buy what you loved.'],
                    ['title' => 'Built with clubs', 'text' => 'We gear up the hiking clubs you already know. Their members get codes, their leaders earn.'],
                ], 'sub' => ['title' => 'Title', 'text' => 'Text']],
                'stats_show' => ['checkbox', 'Show numbers row', '1'],
                'stats' => ['items', 'Numbers (use {gear}, {trips}, {clubs} for live counts)', [
                    ['value' => '{gear}+', 'label' => 'pieces of gear in the range'],
                    ['value' => '{trips}', 'label' => 'trips on the calendar'],
                    ['value' => '{clubs}', 'label' => 'partner hiking clubs'],
                    ['value' => '40%', 'label' => 'less than typical Kampala retail'],
                ], 'sub' => ['value' => 'Number', 'label' => 'Label']],
            ]],
            'home_gear' => ['page' => 'Home', 'label' => 'Gear section', 'fields' => [
                'show' => ['checkbox', 'Show this section', '1'],
                'eyebrow' => ['text', 'Small heading', 'The gear room'],
                'title' => ['text', 'Title', "Kit that's ready for [Ugandan] trails"],
                'text' => ['textarea', 'Text', "Rain shells for Mabira, warm layers for Elgon, boots with grip for Sipi's mud. Tested by our guides, priced for first-timers."],
                'show_categories' => ['checkbox', 'Show category tiles', '1'],
                'button' => ['text', 'Button text', 'See all gear'],
            ]],
            'home_trust' => ['page' => 'Home', 'label' => 'Trust bar (under the gear)', 'fields' => [
                'show' => ['checkbox', 'Show this section', '1'],
                'items' => ['items', 'Promises', [
                    ['label' => 'Premium quality', 'icon' => 'shield'],
                    ['label' => 'Adventure tested', 'icon' => 'mountain'],
                    ['label' => 'Easy online shopping', 'icon' => 'cart'],
                    ['label' => 'Fast & reliable delivery', 'icon' => 'truck'],
                ], 'sub' => ['label' => 'Text', 'icon' => 'Icon (shield, mountain, cart, truck, star, leaf, tent, users)']],
                'words' => ['text', 'Slogan line', 'Equip · Explore · Discover'],
                'button' => ['text', 'Button text', 'Shop our gear'],
                'link' => ['text', 'Button link', '/shop'],
            ]],
            'home_steps' => ['page' => 'Home', 'label' => 'How ordering works', 'fields' => [
                'show' => ['checkbox', 'Show this section', '0'],
                'eyebrow' => ['text', 'Small heading', 'How ordering works'],
                'title' => ['text', 'Title', 'Order today, hit the trail [next week]'],
                'text' => ['textarea', 'Text', 'We order straight from the factory once you pay, so prices stay low and nothing sits in a warehouse. Most orders arrive in 7–10 days.'],
                'steps' => ['items', 'Steps', [
                    ['title' => 'Pick your kit', 'text' => 'Order here, or send us a message on WhatsApp or Instagram.', 'tag' => 'Day 0'],
                    ['title' => 'Pay with MoMo', 'text' => 'MTN, Airtel or card. You get an SMS confirmation straight away.', 'tag' => 'Instant'],
                    ['title' => 'We ship it in', 'text' => 'Your order leaves the factory within days. We send SMS updates along the way.', 'tag' => 'Day 5–7'],
                    ['title' => 'Collect or delivery', 'text' => 'Pick up in Kampala or get it delivered, in time for your hike.', 'tag' => 'Day 7–10'],
                ], 'sub' => ['title' => 'Title', 'text' => 'Text', 'tag' => 'Tag']],
            ]],
            'home_trips' => ['page' => 'Home', 'label' => 'Trips section', 'fields' => [
                'show' => ['checkbox', 'Show this section', '0'],
                'eyebrow' => ['text', 'Small heading', 'Upcoming trips'],
                'title' => ['text', 'Title', 'Weekends worth [waking up] early for'],
                'link' => ['text', 'Link text', 'All trips'],
                'preview_show' => ['checkbox', 'Show 3D trail preview', '1'],
                'preview_eyebrow' => ['text', 'Preview small heading', 'Trail preview'],
                'preview_title' => ['text', 'Preview title', 'See the route before you [lace up]'],
                'preview_text' => ['textarea', 'Preview text', "Every trip has a route map, a day-by-day plan and a gear list, so you know exactly what you're signing up for. Drag the map to look around."],
                'preview_points' => ['list', 'Preview bullet points', "Guides from partner clubs who know every turn\nYour WhatsApp group link arrives by SMS right after you pay\nMissing gear? Add hire items to the same booking"],
            ]],
            'home_peaks' => ['page' => 'Home', 'label' => 'Mountains & trails', 'fields' => [
                'show' => ['checkbox', 'Show this section', '0'],
                'eyebrow' => ['text', 'Small heading', 'Mountains & trails'],
                'title' => ['text', 'Title', "Uganda's high places, [side by side]"],
                'text' => ['textarea', 'Text', 'Hover or tap a peak to see its height, difficulty and the trips that go there. Altitudes come from each destination in the admin panel.'],
            ]],
            'home_vehicles' => ['page' => 'Home', 'label' => 'Vehicles teaser', 'fields' => [
                'show' => ['checkbox', 'Show this section', '0'],
                'eyebrow' => ['text', 'Small heading', 'Expedition vehicles'],
                'title' => ['text', 'Title', 'Need wheels to the [trailhead]?'],
                'text' => ['textarea', 'Text', '4x4s and vans with drivers who know the mountain roads. Book with a trip or on their own.'],
                'button' => ['text', 'Button text', 'See vehicles'],
            ]],
            'home_hire' => ['page' => 'Home', 'label' => 'Hire section', 'fields' => [
                'show' => ['checkbox', 'Show this section', '0'],
                'eyebrow' => ['text', 'Small heading', 'Gear hire'],
                'title' => ['text', 'Title', "Don't buy it yet. [Borrow it.]"],
                'text' => ['textarea', 'Text', 'Tents, sleeping bags, stoves and packs, cleaned and checked after every trip. Pick your dates, collect in Kampala, bring it back muddy.'],
                'button' => ['text', 'Button text', 'Browse hire gear'],
            ]],
            'home_destinations' => ['page' => 'Home', 'label' => 'Destinations section', 'fields' => [
                'show' => ['checkbox', 'Show this section', '0'],
                'eyebrow' => ['text', 'Small heading', 'Where we go'],
                'title' => ['text', 'Title', 'From crater lakes to [the Mountains of the Moon]'],
            ]],
            'home_campsites' => ['page' => 'Home', 'label' => 'Campsites section', 'fields' => [
                'show' => ['checkbox', 'Show this section', '0'],
                'eyebrow' => ['text', 'Small heading', 'Campsites'],
                'title' => ['text', 'Title', 'Pitch up somewhere [quiet]'],
                'text' => ['textarea', 'Text', 'Book a pitch by the night. Add a hire tent and sleeping bag at checkout and arrive with nothing but snacks.'],
            ]],
            'home_clubs' => ['page' => 'Home', 'label' => 'Clubs section', 'fields' => [
                'show' => ['checkbox', 'Show this section', '0'],
                'eyebrow' => ['text', 'Small heading', 'For hiking clubs'],
                'title' => ['text', 'Title', "Lead a club? [Let's gear up your crew.]"],
                'text' => ['textarea', 'Text', 'Small clubs hike every weekend but half the group shows up under-equipped. Partner with us: your members get a discount code, you earn commission on every order, and trip leaders get gear to test.'],
                'perks' => ['items', 'Perks', [
                    ['value' => '10%', 'label' => 'off for members with your club code'],
                    ['value' => '5–10%', 'label' => 'commission to the organiser on every sale'],
                    ['value' => 'Free', 'label' => 'demo gear for your trip leaders'],
                    ['value' => 'Co-run', 'label' => 'trips listed and booked on our site'],
                ], 'sub' => ['value' => 'Big text', 'label' => 'Description']],
                'button' => ['text', 'Button text', 'Become a partner club'],
                'list_title' => ['text', 'Heading above club names', 'Hiking with us'],
                'map_label' => ['text', '3D map label', "This weekend's summit"],
            ]],
            'home_testimonials' => ['page' => 'Home', 'label' => 'Testimonials section', 'fields' => [
                'show' => ['checkbox', 'Show this section', '1'],
                'eyebrow' => ['text', 'Small heading', 'From the trail'],
                'title' => ['text', 'Title', 'People who said ["I\'m not really outdoorsy"]'],
            ]],
            'home_journal' => ['page' => 'Home', 'label' => 'Journal section', 'fields' => [
                'show' => ['checkbox', 'Show this section', '0'],
                'eyebrow' => ['text', 'Small heading', 'Journal'],
                'title' => ['text', 'Title', 'Guides for [first-timers]'],
            ]],
            'home_cta' => ['page' => 'Home', 'label' => 'Closing call to action', 'fields' => [
                'show' => ['checkbox', 'Show this section', '1'],
                'eyebrow' => ['text', 'Small heading', 'Not sure what you need?'],
                'title' => ['text', 'Title', "Tell us the hike. [We'll pack the list.]"],
                'text' => ['textarea', 'Text', "Send us the trip you're joining and your budget. We'll reply with a kit list that fits, usually within the hour."],
                'wa_button' => ['text', 'WhatsApp button text', 'Chat on WhatsApp'],
                'wa_message' => ['text', 'Pre-filled WhatsApp message', 'Hi! I am joining a hike and need help choosing gear.'],
                'ig_button' => ['text', 'Instagram button text', 'DM on Instagram'],
            ]],

            // ================= INNER PAGES =================
            'page_shop' => ['page' => 'Inner pages', 'label' => 'Shop', 'fields' => $hero('Gear that earns its place in your pack', 'Everything is pre-ordered direct from the factory, so you pay a fair price. Most orders arrive in Kampala within 7–10 days.')],
            'page_hire' => ['page' => 'Inner pages', 'label' => 'Gear hire', 'fields' => $hero("Borrow the kit. [Keep the memories.]", 'Weekend camping trip? Hire tents, sleeping bags, stoves and packs from Kampala. Everything is cleaned and checked between trips. Deposits are refunded when the gear comes back.') + [
                'steps' => ['items', 'How hire works', [
                    ['title' => 'Pick dates', 'text' => "Choose pick-up and return days. You're charged per day."],
                    ['title' => 'Pay & deposit', 'text' => 'Pay hire plus a refundable deposit by Mobile Money.'],
                    ['title' => 'Collect', 'text' => "Pick up in Kampala. We'll show you how to pitch it."],
                    ['title' => 'Return', 'text' => 'Bring it back and your deposit is returned the same day.'],
                ], 'sub' => ['title' => 'Title', 'text' => 'Text']],
            ]],
            'page_trips' => ['page' => 'Inner pages', 'label' => 'Trips', 'fields' => $hero('Hikes, camps and [big days out]', "Run with Uganda's best small hiking clubs. Pick a date, pay with Mobile Money, and your trip's WhatsApp group link lands on your phone straight away.")],
            'page_safaris' => ['page' => 'Inner pages', 'label' => 'Safaris', 'fields' => $hero('Uganda [safaris]', 'Bespoke safari planning and wildlife expeditions: Murchison Falls, Queen Elizabeth and the mountain gorillas of Bwindi.', 'Salama Trail Safaris · Safari planning') + [
                'promise' => ['items', 'Why book with us', [
                    ['title' => 'Permits handled', 'text' => 'Gorilla and park permits secured before you pay the balance.'],
                    ['title' => 'Local guides', 'text' => 'Ugandan driver-guides who know where the lions sleep.'],
                    ['title' => 'Gear included', 'text' => 'Binoculars, rain shells and daypacks from our own gear room.'],
                ], 'sub' => ['title' => 'Title', 'text' => 'Text']],
            ]],
            'page_hikes' => ['page' => 'Inner pages', 'label' => 'Hikes', 'fields' => $hero('Uganda hikes [& trails]', 'Guided trail hikes and mountain expeditions on Mount Elgon, the Rwenzoris, Sipi Falls and the forests near Kampala.', 'Salama Trail Adventures · Camping & experiences') + [
                'promise' => ['items', 'Why hike with us', [
                    ['title' => 'Every level', 'text' => 'Easy forest walks to glacier summits, graded honestly.'],
                    ['title' => 'Right gear', 'text' => 'Hire or buy what you need; we check your kit before you go.'],
                    ['title' => 'Group links', 'text' => 'Your WhatsApp trip group is sent the moment you pay.'],
                ], 'sub' => ['title' => 'Title', 'text' => 'Text']],
            ]],
            'page_calendar' => ['page' => 'Inner pages', 'label' => 'Calendar', 'fields' => $hero('Expedition [calendar]', 'Every departure for the next six months, with seats left. Pick a date and book in a couple of taps.') + [
                'rules' => ['list', 'Booking rules shown on the calendar', "Book 30+ days ahead for multi-day expeditions\nGorilla permits sell out fast: book 3+ months in advance\nBookings close automatically before departure"],
            ]],
            'page_inquire' => ['page' => 'Inner pages', 'label' => 'Inquire', 'fields' => $hero('Plan something [bigger]', 'Private expeditions, group and corporate trips, vehicle hire or bulk gear. Tell us what you have in mind and we reply within 24 hours. No sign-in needed.')],
            'page_vehicles' => ['page' => 'Inner pages', 'label' => 'Vehicles', 'fields' => $hero('Expedition [vehicles]', 'Rugged 4x4s and comfortable vans with experienced drivers, for your own trip or ours.') + [
                'empty' => ['text', 'Message when no vehicles are listed', 'Our fleet is coming soon. Call or WhatsApp us to arrange transport today.'],
            ]],
            'page_campsites' => ['page' => 'Inner pages', 'label' => 'Campsites', 'fields' => $hero('Sleep under [Ugandan stars]', "Book a pitch by the night at campsites we've stayed at ourselves. Add hire tents, mats and stoves to the same booking.")],
            'page_destinations' => ['page' => 'Inner pages', 'label' => 'Destinations', 'fields' => $hero('The places that [pull us back]', 'Volcanoes, waterfalls, forests and crater lakes, most of them a few hours from Kampala.')],
            'page_journal' => ['page' => 'Inner pages', 'label' => 'Journal', 'fields' => $hero('Trail notes & [honest gear advice]', 'How-tos for first-timers, trip reports from the clubs, and what we actually pack.')],
            'page_clubs' => ['page' => 'Inner pages', 'label' => 'Partner clubs', 'fields' => $hero('Your club. [Our gear.] Better hikes.', "We partner with Uganda's hiking clubs instead of competing with them. Members save, organisers earn, everyone shows up properly kitted.") + [
                'perks' => ['items', 'Partnership perks', [
                    ['title' => 'Club code', 'text' => 'A personal discount code for your members on gear, hire and trips.'],
                    ['title' => 'Commission', 'text' => "The organiser earns a share of every order placed with the club's code, paid monthly by Mobile Money."],
                    ['title' => 'Leader kit', 'text' => 'Trip leaders get gear to use and review on the trail.'],
                    ['title' => 'Bookings', 'text' => 'List your trips here. We handle payment, SMS and the WhatsApp group link.'],
                ], 'sub' => ['title' => 'Title', 'text' => 'Text']],
                'apply_title' => ['text', 'Application title', 'Tell us about [your club]'],
                'apply_text' => ['textarea', 'Application text', "We'll call you within two days to set up your code and commission rate. No fees, no exclusivity."],
            ]],
            'page_about' => ['page' => 'Inner pages', 'label' => 'About', 'fields' => $hero("We want more people on Uganda's trails", 'First hike. Right gear. Fair price.')],
            'page_contact' => ['page' => 'Inner pages', 'label' => 'Contact', 'fields' => $hero('Say hello. [We reply fast.]', "Questions about sizing, a trip, or a group booking? WhatsApp is quickest.")],
            'page_faq' => ['page' => 'Inner pages', 'label' => 'FAQ', 'fields' => $hero('Good [questions]', 'Pre-orders, payments, hire deposits and what happens on a trip.')],
            'page_gallery' => ['page' => 'Inner pages', 'label' => 'Gallery', 'fields' => $hero('Out [there]', 'Moments from our trips and the clubs we hike with.')],
            'footer' => ['page' => 'Inner pages', 'label' => 'Footer', 'fields' => [
                'about' => ['textarea', 'Footer text', 'Gear, hire and guided trips from Kampala.'],
                'newsletter_placeholder' => ['text', 'Newsletter box placeholder', 'Email or phone for trip drops'],
                'coordinates' => ['text', 'Coordinates line', '0.3476° N, 32.5825° E'],
                'wa_float' => ['text', 'Floating WhatsApp button text', 'Order on WhatsApp'],
            ]],
        ];
    }

    public static function key(string $section, string $field): string
    {
        return "c.{$section}.{$field}";
    }

    public static function field(string $section, string $field): ?array
    {
        return static::sections()[$section]['fields'][$field] ?? null;
    }

    /** Value for "section.field": admin value, else default. items/list come back as arrays. */
    public static function get(string $path)
    {
        [$section, $field] = explode('.', $path, 2);
        $def = static::field($section, $field);
        $type = $def[0] ?? 'text';
        $stored = Setting::allValues()[static::key($section, $field)] ?? null;
        $value = $stored ?? ($def[2] ?? null);

        if ($type === 'items') {
            return is_array($value) ? $value : (json_decode((string) $value, true) ?: []);
        }
        if ($type === 'list') {
            return collect(preg_split('/\r\n|\n|\r/', (string) $value))->map(fn ($l) => trim($l))->filter()->values()->all();
        }
        if ($type === 'checkbox') {
            return (string) $value === '1';
        }

        return $value;
    }
}
