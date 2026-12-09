<?php

namespace App\Support;

/**
 * Fonts and colours chosen by the admin (Settings → Fonts & colours).
 * Everything falls back to the Salama Trail defaults when a setting is empty.
 */
class Theme
{
    /** Font name => [bunny.net slug, weights, CSS fallback]. Only free web fonts. */
    public const FONTS = [
        'Archivo' => ['archivo', '400,500,600,700,800,900', 'sans-serif'],
        'Inter' => ['inter', '400,500,600,700,800', 'sans-serif'],
        'Montserrat' => ['montserrat', '400,500,600,700,800,900,700i,800i,900i', 'sans-serif'],
        'Cabin' => ['cabin', '400,500,600,700', 'sans-serif'],
        'Open Sans' => ['open-sans', '400,500,600,700,800', 'sans-serif'],
        'Lato' => ['lato', '400,700,900', 'sans-serif'],
        'Work Sans' => ['work-sans', '400,500,600,700,800,900', 'sans-serif'],
        'Nunito Sans' => ['nunito-sans', '400,600,700,800,900', 'sans-serif'],
        'Roboto' => ['roboto', '400,500,700,900', 'sans-serif'],
        'Poppins' => ['poppins', '400,500,600,700,800,900', 'sans-serif'],
        'Raleway' => ['raleway', '400,500,600,700,800,900', 'sans-serif'],
        'DM Sans' => ['dm-sans', '400,500,700', 'sans-serif'],
        'Barlow' => ['barlow', '400,500,600,700,800,900', 'sans-serif'],
        'Barlow Condensed' => ['barlow-condensed', '400,500,600,700,800,900', 'sans-serif'],
        'Oswald' => ['oswald', '400,500,600,700', 'sans-serif'],
        'Bebas Neue' => ['bebas-neue', '400', 'sans-serif'],
        'Playfair Display' => ['playfair-display', '400,500,600,700,800,900', 'serif'],
        'Instrument Serif' => ['instrument-serif', '400', 'serif'],
        'Pacifico' => ['pacifico', '400', 'cursive'],
    ];

    /** Ready-made pairings: [headings, body, accent words]. */
    public const PRESETS = [
        'salama' => ['Salama Trail: Montserrat + Open Sans (brand)', 'Montserrat', 'Open Sans', ''],
        'tefxia' => ['Classic: Archivo + Inter', 'Archivo', 'Inter', ''],
        'adventure' => ['Adventure & outdoor: Montserrat + Open Sans', 'Montserrat', 'Open Sans', ''],
        'adventure_alt' => ['Adventure & outdoor: Cabin + Lato', 'Cabin', 'Lato', ''],
        'luxury' => ['Luxury lodges: Playfair Display + Lato', 'Playfair Display', 'Lato', ''],
        'editorial' => ['Boutique & editorial: Instrument Serif + Work Sans', 'Instrument Serif', 'Work Sans', ''],
        'coastal' => ['Lakes & beaches: Nunito Sans + Pacifico accents', 'Nunito Sans', 'Nunito Sans', 'Pacifico'],
        'booking' => ['Tours & booking: Roboto + Open Sans', 'Roboto', 'Open Sans', ''],
        'bold' => ['Bold expedition: Oswald + Lato', 'Oswald', 'Lato', ''],
    ];

    public static function fontOptions(bool $withDefault = false): array
    {
        $o = $withDefault ? ['' => 'Same as headings'] : [];
        foreach (self::FONTS as $name => $f) {
            $o[$name] = $name;
        }

        return $o;
    }

    public static function presetOptions(): array
    {
        return ['custom' => 'Custom (use the three choices below)'] + array_map(fn ($p) => $p[0], self::PRESETS);
    }

    /** [heading, body, accent] after applying the preset (if any). */
    public static function fonts(): array
    {
        $preset = setting('font_preset', 'custom');
        if (isset(self::PRESETS[$preset])) {
            [, $h, $b, $a] = self::PRESETS[$preset];
        } else {
            $h = setting('font_heading') ?: 'Montserrat';
            $b = setting('font_body') ?: 'Open Sans';
            $a = setting('font_accent') ?: '';
        }
        $ok = fn ($f) => isset(self::FONTS[$f]) ? $f : null;

        return [$ok($h) ?? 'Montserrat', $ok($b) ?? 'Open Sans', $ok($a)];
    }

    public static function fontUrl(): string
    {
        $parts = [];
        foreach (array_unique(array_filter(self::fonts())) as $name) {
            [$slug, $weights] = self::FONTS[$name];
            $parts[] = $slug.':'.$weights;
        }

        return 'https://fonts.bunny.net/css?family='.implode('|', $parts).'&display=swap';
    }

    private static function stack(string $name): string
    {
        return "'".$name."', ".self::FONTS[$name][2];
    }

    private static function hex(?string $v): ?string
    {
        return preg_match('/^#[0-9a-fA-F]{6}$/', (string) $v) ? strtolower($v) : null;
    }

    /** Mix a colour towards black (amount < 0) or white (amount > 0). */
    private static function shade(string $hex, float $amount): string
    {
        [$r, $g, $b] = array_map('hexdec', str_split(substr($hex, 1), 2));
        $t = $amount < 0 ? 0 : 255;
        $p = abs($amount);
        $mix = fn ($c) => (int) round($c + ($t - $c) * $p);

        return sprintf('#%02x%02x%02x', $mix($r), $mix($g), $mix($b));
    }

    /** CSS printed after the theme stylesheets so the admin's choices win. */
    public static function css(): string
    {
        [$h, $b, $a] = self::fonts();
        $vars = [
            '--display' => self::stack($h),
            '--serif' => self::stack($a ?: $h),
            '--sans' => self::stack($b),
            '--mono' => self::stack($h),
        ];

        $primary = self::hex(setting('color_primary'));
        $accent = self::hex(setting('color_accent'));
        $sand = self::hex(setting('color_sand'));
        $cream = self::hex(setting('color_background'));
        $text = self::hex(setting('color_text'));
        if ($primary) {
            $vars += ['--ink' => $primary, '--night' => self::shade($primary, -0.3), '--pine' => self::shade($primary, 0.1), '--fern' => self::shade($primary, 0.22)];
        }
        if ($accent) {
            $vars += ['--ember' => $accent, '--ember-d' => self::shade($accent, -0.16), '--clay' => self::shade($accent, -0.16)];
        }
        if ($sand) {
            $vars += ['--sand' => $sand, '--lichen' => self::shade($sand, 0.45)];
        }
        if ($cream) {
            $vars += ['--paper' => $cream, '--bone' => $cream];
        }
        if ($text) {
            $vars += ['--charcoal' => $text];
        }

        $css = ':root{'.collect($vars)->map(fn ($v, $k) => "$k:$v")->implode(';').'}';
        $css .= '.serif{font-family:var(--serif)}';
        if ($accent) {
            $css .= '.hero h1 .serif,.hs-title .serif,.on-dark .serif,.section--dark .serif,.section--pine .serif,.page-hero .serif,.cta-band .serif{color:'.self::shade($accent, 0.18).'}';
        }
        if ($text) {
            $css .= 'body{color:'.$text.'}';
        }

        $base = (int) setting('font_base_size', 0);
        if ($base >= 13 && $base <= 22) {
            $css .= 'html{font-size:'.$base.'px}body{font-size:'.$base.'px}';
        }
        $weight = (int) setting('heading_weight', 0);
        if (in_array($weight, [400, 500, 600, 700, 800, 900], true)) {
            $css .= 'h1,h2,h3,.hs-title,.page-hero h1,.trip-hero h1,.section-head h2{font-weight:'.$weight.'}';
        }
        if (setting('heading_uppercase', '1') === '0') {
            $css .= 'h1,h2,.hs-title,.section-head h2,.page-hero h1,.trip-hero h1,.block-title,.hike-split h3,.p-card__name,.qb-card h4,.hike-list b{text-transform:none}';
        }
        $radius = setting('button_style', '');
        $r = ['pill' => '999px', 'rounded' => '10px', 'square' => '2px'][$radius] ?? null;
        if ($r) {
            $css .= '.btn{border-radius:'.$r.'}';
        }

        return $css;
    }
}
