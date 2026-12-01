<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['encrypted' => 'boolean'];

    /** Keys that hold secrets: stored encrypted, never echoed back into forms. */
    public const SECRET_KEYS = [
        'egosms_password',
        'flutterwave_secret_key',
        'flutterwave_secret_hash',
        'pesapal_consumer_secret',
        'google_client_secret',
    ];

    public static function allValues(): array
    {
        return Cache::rememberForever('settings.all', function () {
            if (! Schema::hasTable('settings')) {
                return [];
            }

            return static::query()->get()->mapWithKeys(function ($s) {
                $value = $s->value;
                if ($s->encrypted && $value !== null && $value !== '') {
                    try {
                        $value = Crypt::decryptString($value);
                    } catch (\Throwable) {
                        $value = null;
                    }
                }

                return [$s->key => $value];
            })->all();
        });
    }

    public static function get(string $key, $default = null)
    {
        $v = static::allValues()[$key] ?? null;

        return ($v === null || $v === '') ? $default : $v;
    }

    public static function put(string $key, $value): void
    {
        $secret = in_array($key, self::SECRET_KEYS, true);
        static::updateOrCreate(['key' => $key], [
            'value' => $secret && $value !== null && $value !== '' ? Crypt::encryptString($value) : $value,
            'encrypted' => $secret,
        ]);
        Cache::forget('settings.all');
    }

    public static function flag(string $key): bool
    {
        return (bool) static::get($key, false);
    }
}
