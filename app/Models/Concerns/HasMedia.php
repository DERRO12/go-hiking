<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasMedia
{
    public static function mediaUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }
        if (Str::startsWith($path, '/')) {
            return asset(ltrim($path, '/'));
        }

        // Served by the /media route, so uploads work even where the host blocks the public/storage symlink.
        return asset('media/'.ltrim($path, '/'));
    }

    public function getImageUrlAttribute(): ?string
    {
        return static::mediaUrl($this->image ?? $this->photo ?? $this->logo ?? null);
    }

    /**
     * Turn video links (YouTube, Vimeo, TikTok, Facebook, direct .mp4 / uploads) into embeddable items.
     *
     * @return array<int, array{type:string, src:string, url:string}>
     */
    public function getVideoEmbedsAttribute(): array
    {
        return collect($this->videos ?? [])->map(function ($url) {
            $url = trim((string) $url);
            if ($url === '') {
                return null;
            }
            if (preg_match('~(?:youtube\.com/(?:watch\?v=|shorts/|embed/)|youtu\.be/)([\w-]{6,})~', $url, $m)) {
                return ['type' => 'iframe', 'src' => 'https://www.youtube-nocookie.com/embed/'.$m[1].'?rel=0', 'url' => $url];
            }
            if (preg_match('~vimeo\.com/(\d+)~', $url, $m)) {
                return ['type' => 'iframe', 'src' => 'https://player.vimeo.com/video/'.$m[1], 'url' => $url];
            }
            if (preg_match('~tiktok\.com/.+/video/(\d+)~', $url, $m)) {
                return ['type' => 'iframe', 'src' => 'https://www.tiktok.com/embed/v2/'.$m[1], 'url' => $url, 'portrait' => true];
            }
            if (preg_match('~\.(mp4|webm|mov)(\?.*)?$~i', $url) || ! Str::startsWith($url, 'http')) {
                return ['type' => 'video', 'src' => static::mediaUrl($url), 'url' => $url];
            }

            return ['type' => 'link', 'src' => $url, 'url' => $url]; // Instagram, Facebook etc: open in new tab
        })->filter()->values()->all();
    }

    public function getGalleryUrlsAttribute(): array
    {
        return collect($this->gallery ?? [])->map(fn ($p) => static::mediaUrl($p))->filter()->values()->all();
    }
}
