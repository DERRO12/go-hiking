<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\SmsLog;
use Illuminate\Support\Facades\Http;

/**
 * EgoSMS (egosms.co) gateway. Credentials are entered by the admin under Settings, never in code.
 */
class SmsService
{
    public function enabled(): bool
    {
        return Setting::flag('sms_enabled')
            && Setting::get('egosms_username')
            && Setting::get('egosms_password');
    }

    public static function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);
        if (str_starts_with($digits, '0')) {
            $digits = '256'.substr($digits, 1);
        } elseif (strlen($digits) === 9) {
            $digits = '256'.$digits;
        }

        return $digits;
    }

    public function send(string $to, string $message): bool
    {
        $to = self::normalizePhone($to);
        $log = SmsLog::create(['to' => $to, 'message' => $message, 'status' => 'queued']);

        if (! $this->enabled()) {
            $log->update(['status' => 'skipped', 'response' => 'SMS disabled or EgoSMS credentials missing in Settings.']);

            return false;
        }

        $base = Setting::flag('egosms_sandbox')
            ? 'http://sandbox.egosms.co/api/v1/plain/'
            : rtrim(Setting::get('egosms_api_url', 'https://www.egosms.co/api/v1/plain/'), '/').'/';

        try {
            $response = Http::timeout(20)->get($base, [
                'number' => $to,
                'message' => $message,
                'username' => Setting::get('egosms_username'),
                'password' => Setting::get('egosms_password'),
                'sender' => Setting::get('egosms_sender_id', 'SalamaTrail'),
                'priority' => 0,
            ]);
            $body = trim($response->body());
            $ok = $response->successful() && stripos($body, 'ok') !== false;
            $log->update(['status' => $ok ? 'sent' : 'failed', 'response' => mb_substr($body, 0, 1000)]);

            return $ok;
        } catch (\Throwable $e) {
            $log->update(['status' => 'failed', 'response' => $e->getMessage()]);

            return false;
        }
    }

    public function notifyAdmin(string $message): void
    {
        if ($phone = Setting::get('admin_sms_phone')) {
            $this->send($phone, $message);
        }
    }
}
