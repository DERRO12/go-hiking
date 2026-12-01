<?php

use App\Models\Setting;

if (! function_exists('ugx')) {
    function ugx(?int $amount): string
    {
        return 'UGX '.number_format((int) $amount);
    }
}

if (! function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('wa_link')) {
    /** wa.me link to the store's WhatsApp number with a pre-filled message. */
    function wa_link(string $message = ''): string
    {
        $number = preg_replace('/\D+/', '', (string) Setting::get('whatsapp_number', Setting::get('contact_phone', '')));
        if (str_starts_with($number, '0')) {
            $number = '256'.substr($number, 1);
        }

        return 'https://wa.me/'.$number.($message !== '' ? '?text='.rawurlencode($message) : '');
    }
}

if (! function_exists('media')) {
    function media(?string $path): ?string
    {
        return \App\Models\Product::mediaUrl($path);
    }
}

if (! function_exists('content')) {
    /** Editable page content: content('home_hero.title'). */
    function content(string $path)
    {
        return \App\Content\PageContent::get($path);
    }
}

if (! function_exists('fancy')) {
    /** Escape text and turn [words] into the italic serif accent. */
    function fancy(?string $text): string
    {
        return preg_replace('/\[(.+?)\]/', '<span class="serif">$1</span>', e((string) $text));
    }
}
