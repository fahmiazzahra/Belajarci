<?php

namespace App\Helpers;

class DiskonHelper
{
    /**
     * Hitung nominal diskon dalam rupiah berdasarkan total harga sebelum diskon.
     *
     * @param float $totalHarga
     * @return float Nominal diskon dalam Rupiah
     */
    public static function hitung(float $totalHarga): float
    {
        $persenDiskon = 0;

        // Aturan range harga berdasarkan gambar skenario promo
        if ($totalHarga >= 50000000) {
            $persenDiskon = 15; // ≥ Rp 50.000.000
        } elseif ($totalHarga >= 30000000) {
            $persenDiskon = 10; // Rp 30.000.000 - Rp 49.999.999
        } elseif ($totalHarga >= 10000000) {
            $persenDiskon = 5;  // Rp 10.000.000 - Rp 29.999.999
        } else {
            $persenDiskon = 0;  // < Rp 10.000.000
        }

        // Return hasil berupa nominal rupiah (bukan persen)
        return ($persenDiskon / 100) * $totalHarga;
    }
}