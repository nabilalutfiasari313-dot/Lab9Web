<?php
function e(string $nilai): string
{
    return htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8');
}

function formatRupiah(float $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function hitungDiskon(float $harga, float $persen = 10): float
{
    return $harga * ($persen / 100);
}

function hitungTotal(float $harga, int $jumlah): float
{
    return $harga * $jumlah;
}

function konversiCelciusKeFahrenheit(float $c): float
{
    return ($c * 9 / 5) + 32;
}

function tentukanStatusNilai(float $nilai): string
{
    if ($nilai >= 85) {
        return 'A (Sangat Baik)';
    } elseif ($nilai >= 75) {
        return 'B (Baik)';
    } elseif ($nilai >= 60) {
        return 'C (Cukup)';
    }
    return 'D (Perlu Perbaikan)';
}

function validasiEmail(string $email): bool
{
    return filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false;
}

function ringkasTeks(string $teks, int $panjang = 80, string $akhiran = '...'): string
{
    $teks = trim($teks);
    if (mb_strlen($teks, 'UTF-8') <= $panjang) {
        return $teks;
    }
    return rtrim(mb_substr($teks, 0, $panjang, 'UTF-8')) . $akhiran;
}