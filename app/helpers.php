<?php

if (!function_exists('formatCurrency')) {
    /**
     * Format angka menjadi format Rupiah
     */
    function formatCurrency($amount)
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}

if (!function_exists('getGreeting')) {
    /**
     * Menampilkan salam sesuai jam
     */
    function getGreeting()
    {
        $hour = date('H');

        if ($hour < 12) {
            return 'Selamat Pagi';
        } elseif ($hour < 15) {
            return 'Selamat Siang';
        } elseif ($hour < 18) {
            return 'Selamat Sore';
        } else {
            return 'Selamat Malam';
        }
    }
}

if (!function_exists('formatTanggalIndo')) {
    /**
     * Format tanggal ke format Indonesia (dd Month yyyy)
     */
    function formatTanggalIndo($tanggal)
    {
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        $pecahkan = explode('-', date('Y-m-d', strtotime($tanggal)));
        return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
    }
}

if (!function_exists('hitungUmur')) {
    /**
     * Hitung umur dari tanggal lahir
     */
    function hitungUmur($tanggal_lahir)
    {
        $birthDate = new DateTime($tanggal_lahir);
        $today = new DateTime('today');
        return $birthDate->diff($today)->y . ' tahun';
    }
}
