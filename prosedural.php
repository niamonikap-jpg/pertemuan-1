<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898
// Lab Sheet Pertemuan 1 - Versi Prosedural

$buku = [
    [
        'judul' => 'Laskar Pelangi',
        'penulis' => 'Andrea Hirata',
        'tahun' => 2005,
    ],
    [
        'judul' => 'Bumi Manusia',
        'penulis' => 'Pramoedya Ananta Toer',
        'tahun' => 1980,
    ],
    [
        'judul' => 'Negeri 5 Menara',
        'penulis' => 'Ahmad Fuadi',
        'tahun' => 2009,
    ],
];

foreach ($buku as $item) {
    echo "{$item['judul']} - {$item['penulis']} ({$item['tahun']})\n";
}
