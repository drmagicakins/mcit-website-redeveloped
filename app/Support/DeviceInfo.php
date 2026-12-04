<?php
declare(strict_types=1);

namespace App\Support;

/**
 * Best-effort device/browser detection from a User-Agent string.
 * Deliberately simple: it is shown to the customer as a familiar label
 * ("Chrome on Windows"), never used for security decisions on its own.
 */
final class DeviceInfo
{
    public static function browser(string $ua): string
    {
        $ua = strtolower($ua);
        return match (true) {
            str_contains($ua, 'edg/')                 => 'Edge',
            str_contains($ua, 'opr/') || str_contains($ua, 'opera') => 'Opera',
            str_contains($ua, 'chrome') && !str_contains($ua, 'chromium') => 'Chrome',
            str_contains($ua, 'firefox')              => 'Firefox',
            str_contains($ua, 'safari') && !str_contains($ua, 'chrome') => 'Safari',
            default                                   => 'Browser',
        };
    }

    public static function platform(string $ua): string
    {
        $ua = strtolower($ua);
        return match (true) {
            str_contains($ua, 'windows')               => 'Windows',
            str_contains($ua, 'android')               => 'Android',
            str_contains($ua, 'iphone') || str_contains($ua, 'ipad') => 'iOS',
            str_contains($ua, 'mac os') || str_contains($ua, 'macintosh') => 'macOS',
            str_contains($ua, 'linux')                 => 'Linux',
            default                                    => 'Unknown device',
        };
    }

    public static function label(string $ua): string
    {
        return self::browser($ua) . ' on ' . self::platform($ua);
    }
}
