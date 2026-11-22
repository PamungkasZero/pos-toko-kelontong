<?php

if (! function_exists('rupiah')) {
    /**
     * Format number to Rupiah format: "Rp 15.000" (no decimals).
     */
    function rupiah(int|float|null $amount): string
    {
        $number = (int) ($amount ?? 0);
        return 'Rp ' . number_format($number, 0, ',', '.');
    }
}

if (! function_exists('format_rupiah')) {
    /**
     * Alias for rupiah().
     */
    function format_rupiah(int|float|null $amount): string
    {
        return rupiah($amount);
    }
}
