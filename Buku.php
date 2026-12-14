<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898
// Lab Sheet Pertemuan 1 - Versi OOP

class Buku
{
    public string $judul;
    public string $penulis;
    public int $tahun;

    public function __construct(string $judul, string $penulis, int $tahun)
    {
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->tahun = $tahun;
    }

    public function info(): string
    {
        return "{$this->judul} - {$this->penulis} ({$this->tahun})";
    }
}

$daftarBuku = [
    new Buku('Laskar Pelangi', 'Andrea Hirata', 2005),
    new Buku('Bumi Manusia', 'Pramoedya Ananta Toer', 1980),
    new Buku('Negeri 5 Menara', 'Ahmad Fuadi', 2009),
];

foreach ($daftarBuku as $buku) {
    echo $buku->info() . "\n";
}
