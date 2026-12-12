<?php

namespace App\Support;

class NumberInput
{
    /**
     * Normalize Indonesian / formatted Rupiah integer input (e.g. "350.000", "Rp 1.500.000",
     * "1.200.000,00") into a plain integer string while leaving genuinely invalid values untouched
     * so Laravel's `integer` validation rule can reject them cleanly.
     */
    public static function normalizeRupiah(mixed $value): mixed
    {
        if ($value === null || is_int($value)) {
            return $value;
        }

        if (! is_string($value) && ! is_float($value)) {
            return $value;
        }

        $raw = trim((string) $value);
        if ($raw === '') {
            return null;
        }

        $cleaned = preg_replace('/^(?:rp\.?|idr)/i', '', $raw);
        $cleaned = preg_replace('/\s+/', '', (string) $cleaned);

        if ($cleaned === '') {
            return $raw;
        }

        if (preg_match('/^-?\d+$/', $cleaned)) {
            return $cleaned;
        }

        if (preg_match('/^(-?\d+(?:\.\d{3})*),0{1,2}$/', $cleaned, $matches)) {
            return str_replace('.', '', $matches[1]);
        }

        if (preg_match('/^(-?\d+(?:,\d{3})+)\.0{1,2}$/', $cleaned, $matches)) {
            return str_replace(',', '', $matches[1]);
        }

        if (preg_match('/^-?\d+(?:\.\d{3})+$/', $cleaned)) {
            return str_replace('.', '', $cleaned);
        }

        if (preg_match('/^-?\d+(?:,\d{3})+$/', $cleaned)) {
            return str_replace(',', '', $cleaned);
        }

        return $raw;
    }
}
