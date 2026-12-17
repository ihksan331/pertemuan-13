<?php

interface Diskon
{
    public function hitung(float $total): float;
}

class DiskonPelajar implements Diskon
{
    public function hitung(float $total): float
    {
        return $total * 0.9;
    }
}

class DiskonMember implements Diskon
{
    public function hitung(float $total): float
    {
        return max(0, $total - 5000);
    }
}

class TanpaDiskon implements Diskon
{
    public function hitung(float $total): float
    {
        return $total;
    }
}

class Kasir
{
    public function bayar(float $total, Diskon $d): float
    {
        return $d->hitung($total);
    }
}

// Uji coba
$kasir = new Kasir();
echo "DiskonPelajar (100.000): " . $kasir->bayar(100000, new DiskonPelajar()) . "\n";
echo "DiskonMember (100.000): " . $kasir->bayar(100000, new DiskonMember()) . "\n";
echo "TanpaDiskon (100.000): " . $kasir->bayar(100000, new TanpaDiskon()) . "\n";
