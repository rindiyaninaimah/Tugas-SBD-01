<?php


if (!function_exists('hitung_diskon')) {
    function hitung_diskon(int $totalPembelian): int
    {
        $diskon = 0;

        if ($totalPembelian >= 500000) {
            $diskon = 50000;
        } elseif ($totalPembelian >= 250000) {
            $diskon = 20000;
        }

        return $diskon;
    }
}