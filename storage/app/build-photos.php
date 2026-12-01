<?php
// One-off: resolve Wikimedia Commons titles to 1280px thumbnail URLs + attribution. Output: database/seeders/data/photos.php
$map = [
  'hero' => 'A scenic view from hillside trail looking over a green valley on the ranges of the Rwenzori in Kabalore district, Western Uganda.jpg',
  'default' => 'Lake Bunyonyi, Uganda.jpg',
  'dest_sipi' => 'Sipi Falls, Mount Elgon National Park, Uganda 05.jpg',
  'dest_elgon' => 'Mount Elgon - 16478985770.jpg',
  'dest_rwenzori' => 'Forest of Rwenzori.jpg',
  'dest_bunyonyi' => 'Lake Bunyonyi, Uganda.jpg',
  'dest_mabira' => 'Inside Mabira Forest.jpg',
  'dest_virunga' => 'View of the Volcano Muhavura - panoramio.jpg',
  'trip_mabira' => 'A stagnant stream in Mabira Forest.jpg',
  'trip_sipi' => 'Sipi Falls, Kapchorwa District, Eastern Uganda 04.jpg',
  'trip_bunyonyi' => 'View of Lake Bunyonyi in Kabaale District.jpg',
  'trip_elgon' => 'Mount Elgon-Wagagai.jpg',
  'trip_rwenzori' => 'Ruwenzori Upper Bigo Bog.jpg',
  'trip_sunrise' => 'Kampala skyline.jpg',
  'trip_gorilla' => 'Mountain gorilla (Gorilla beringei beringei) female eating root.jpg',
  'camp_sipi' => 'White and yellow camping tent in the middle of forest.jpg',
  'camp_bunyonyi' => 'The punishment island on Lake Bunyonyi in Kabale District in Western Uganda 02.jpg',
  'camp_mabira' => 'Tent site at Trekking-Camp Kniebis in the Schwarzwald.jpg',
  'post_wear' => 'A group of people trekking in mgahinga national park, Uganda.jpg',
  'post_rain' => 'Hiker standing on a log at the Alouette Lake near Maple Ridge, British Columbia surrounded by mist and precipitation. Photo by Robert Alexander Wilson, 2017 (Unsplash).jpg',
  'post_sipi' => 'Sipi Falls Main Drop.jpg',
  'gear_tent' => 'Ergaki, Camping tent in the wild, Sayan Mountains, Siberia, Russia.jpg',
  'gear_backpack' => 'Hiking West Mountain (19672613473).jpg',
  'gear_boot' => 'Hiking boots and foot prints.jpeg',
  'gear_jacket' => 'Approaching fog.jpg',
  'gear_sleep' => 'A person adjusting a sleeping bag inside a tent.jpg',
  'gear_stove' => 'Pasta Cooking on a Camping Stove - Algonquin Provincial Park 2019-09-21 (01).jpg',
  'gear_lamp' => 'Boy Scout Trail at Night with Hiker using a Headlamp (40503845552).jpg',
  'gear_bottle' => 'Researchers hiking in the Pinto Mountain area (51194404824).jpg',
  'gear_compass' => 'Jebel Toubkal and a group of hikers.jpg',
  'gear_tarp' => 'Tent, sleeping bag, and backpack.jpg',
  'page_shop' => 'Tent, sleeping bag, and backpack.jpg',
  'page_hire' => 'Tent site at Trekking-Camp Kniebis in the Schwarzwald.jpg',
  'page_trips' => 'Visitors trekking in Mgahinga Gorilla National Park.jpg',
  'page_calendar' => 'Nyakalengija at 1615m the start of hiking.jpg',
  'page_campsites' => 'Campfire flames at night.jpg',
  'page_destinations' => 'Rwenzori night Kitasamba.jpg',
  'page_journal' => 'Mabira forest in Uganda.jpg',
  'page_clubs' => 'Visitors trekking in Mgahinga Gorilla National Park en route to the Batwa community, Uganda.jpg',
  'page_about' => 'RESTING POINT AT GWOROK HILL.jpg',
  'page_contact' => 'Skyline of Kampala.jpg',
  'page_faq' => 'Montain hiking.jpg',
  'page_gallery' => 'Sipi Falls Main Drop.jpg',
  'page_inquire' => 'Mountain Gorilla in Mgahinga Gorilla National Park 1.jpg',
  'page_vehicles' => 'Road to Jinja.jpg',
  'gal_1' => 'Ruwenzori Moss 1.jpg',
  'gal_2' => 'Malachite kingfisher (Corythornis cristatus) - Lake Bunyonyi 16.jpg',
  'gal_3' => 'Campfire and sparks in Anttoora 3.jpg',
  'gal_4' => '064 Mountain gorilla climbing a tree at Bwindi Impenetrable Forest National Park (crop) Photo by Giles Laurent.jpg',
  'gal_5' => 'Interesting rocks around Sipi falls.jpg',
  'gal_6' => 'Mount Elgon-2.jpg',
  'gal_7' => 'Tree stem in Mabira Forest Central Reserve.jpg',
  'gal_8' => 'Pied kingfisher (Ceryle rudis) - Lake Bunyonyi 11.jpg',
];
$out = [];
$ctx = stream_context_create(['http' => ['header' => "User-Agent: GoHikingSiteBuilder/1.0\r\n", 'timeout' => 30]]);
foreach (array_chunk($map, 20, true) as $chunk) {
    $titles = implode('|', array_map(fn ($t) => 'File:'.$t, array_unique(array_values($chunk))));
    $url = 'https://commons.wikimedia.org/w/api.php?action=query&format=json&prop=imageinfo&iiprop=url|extmetadata&iiurlwidth=1280&titles='.rawurlencode($titles);
    $j = json_decode(file_get_contents($url, false, $ctx), true);
    $byTitle = [];
    foreach ($j['query']['normalized'] ?? [] as $n) { $norm[$n['from']] = $n['to']; }
    foreach ($j['query']['pages'] as $p) { if (isset($p['imageinfo'])) $byTitle[$p['title']] = $p['imageinfo'][0]; }
    foreach ($chunk as $key => $t) {
        $full = $norm['File:'.$t] ?? 'File:'.$t;
        $ii = $byTitle[$full] ?? null;
        if (! $ii) { fwrite(STDERR, "MISSING $key $t\n"); continue; }
        $m = $ii['extmetadata'];
        $artist = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($m['Artist']['value'] ?? 'Unknown'))));
        $src = preg_replace('/\?.*$/', '', $ii['thumburl'] ?? $ii['url']);
        $src = str_replace('https://thumb.wikimedia.org/', 'https://upload.wikimedia.org/', $src);
        $out[$key] = ['url' => $src, 'title' => substr($full, 5), 'page' => $ii['descriptionurl'], 'author' => mb_substr($artist, 0, 120), 'license' => $m['LicenseShortName']['value'] ?? '', 'license_url' => $m['LicenseUrl']['value'] ?? ''];
    }
}
file_put_contents(__DIR__.'/../../database/seeders/data/photos.php', "<?php\n\n// Real photographs from Wikimedia Commons (free licences, attribution in /p/photo-credits). Generated once.\nreturn ".var_export($out, true).";\n");
echo count($out)." photos\n";
