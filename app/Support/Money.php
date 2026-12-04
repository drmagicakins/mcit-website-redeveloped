<?php
declare(strict_types=1);

namespace App\Support;

/**
 * Currency formatting helpers (shared by views and PDF-ish outputs).
 */
final class Money
{
    public static function format(float|int|string|null $amount, bool $withSymbol = true): string
    {
        return money($amount, $withSymbol);
    }

    /** Format kobo-free naira string used on invoices: "NGN 135,000.00". */
    public static function code(float|int|null $amount): string
    {
        return APP_CURRENCY . ' ' . number_format((float) ($amount ?? 0), 2);
    }
}
