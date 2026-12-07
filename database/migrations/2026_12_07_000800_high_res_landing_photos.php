<?php

use App\Content\PageContent;
use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Data migration: full-resolution (2560px) Uganda landscapes for the landing hero and key headers.
 * Only replaces our own earlier defaults, never an image the admin uploaded.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }
        $h = fn ($n) => "/images/hero/$n.jpg";
        $ours = fn ($v) => $v === null || $v === '' || str_starts_with((string) $v, '/images/photos/') || str_starts_with((string) $v, '/images/brand/');

        if (Schema::hasTable('hero_slides')) {
            $plan = [
                0 => ['bunyonyi-sunset', null],
                1 => ['sipi-falls', null],
                2 => ['rwenzori-peaks', ['Tefxia Adventure · Lake Bunyonyi', 'Tefxia Adventure · Rwenzori Mountains']],
                3 => ['elephants-kazinga', ['Tefxia Safaris · Bwindi', 'Tefxia Safaris · Queen Elizabeth']],
                4 => ['murchison-nile', null],
            ];
            foreach (DB::table('hero_slides')->orderBy('sort')->orderBy('id')->get()->values() as $i => $s) {
                if (! isset($plan[$i]) || ! $ours($s->image) || $s->video) {
                    continue;
                }
                [$img, $eyebrow] = $plan[$i];
                $upd = ['image' => $h($img), 'updated_at' => now()];
                if ($eyebrow && $s->eyebrow === $eyebrow[0]) {
                    $upd['eyebrow'] = $eyebrow[1];
                }
                DB::table('hero_slides')->where('id', $s->id)->update($upd);
            }
        }

        foreach ([
            'home_hero.bg_image' => 'bunyonyi-sunset',
            'page_safaris.image' => 'elephants-kazinga',
            'page_hikes.image' => 'rwenzori-kitandara',
            'page_destinations.image' => 'bunyonyi-islands',
        ] as $path => $img) {
            [$sec, $field] = explode('.', $path);
            $key = PageContent::key($sec, $field);
            if ($ours(DB::table('settings')->where('key', $key)->value('value'))) {
                Setting::put($key, $h($img));
            }
        }

        // credits (Creative Commons attribution)
        if (Schema::hasTable('pages')) {
            $page = DB::table('pages')->where('slug', 'photo-credits')->first();
            $credits = [
                ['Lake Bunyonyi (48073116058)', 'Lake_Bunyonyi_(48073116058).jpg', 'Rod Waddington', 'CC BY-SA 2.0', 'https://creativecommons.org/licenses/by-sa/2.0'],
                ['Sipi Falls, Mount Elgon National Park, Uganda 03', 'Sipi_Falls,_Mount_Elgon_National_Park,_Uganda_03.jpg', 'Sandra Aceng', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0'],
                ['Alexandra Peak Margherita Peak Rwenzori', 'Alexandra_Peak_Margherita_Peak_Rwenzori.jpg', 'Rafał Kozubek', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0'],
                ['Queen Elizabeth National Park. Elephants near Kazinga Channel', 'Queen_Elizabeth_National_Park._Elephants_near_Kazinga_Channel.jpg', 'Yakov Fedorov', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0'],
                ['White waters of Murchison Falls', 'White_waters_of_Murchison_Falls_in_Murchison_Falls_National_Park.jpg', 'Kalamyaaron', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0'],
                ['Lower Kitandara Lake', 'Lower_Kitandara_Lake.jpg', 'Rafał Kozubek', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0'],
                ['Lake Bunyonyi Islands 06', 'Lake_Bunyonyi_Islands_06.jpg', 'Shaayflix Dr Shaay', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0'],
            ];
            $li = '';
            foreach ($credits as [$t, $file, $a, $l, $lu]) {
                $li .= '<li><a href="https://commons.wikimedia.org/wiki/File:'.e($file).'" target="_blank" rel="noopener">'.e($t).'</a> by '.e($a).', <a href="'.e($lu).'" target="_blank" rel="noopener">'.e($l).'</a></li>';
            }
            if ($page && ! str_contains((string) $page->body, 'Kitandara')) {
                $body = str_contains((string) $page->body, '</ul>') ? preg_replace('~</ul>~', $li.'</ul>', (string) $page->body, 1) : $page->body.'<ul>'.$li.'</ul>';
                DB::table('pages')->where('id', $page->id)->update(['body' => $body, 'updated_at' => now()]);
            } elseif (! $page) {
                DB::table('pages')->insert(['slug' => 'photo-credits', 'title' => 'Photo credits', 'in_footer' => true, 'body' => '<p>Photographs shared on Wikimedia Commons under free licences:</p><ul>'.$li.'</ul>', 'created_at' => now(), 'updated_at' => now()]);
            }
        }

        \Illuminate\Support\Facades\Cache::forget('settings.all');
    }

    public function down(): void
    {
    }
};
