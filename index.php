<?php

declare(strict_types=1);

require_once __DIR__ . '/Buku.php';

$daftarBuku = [
    new Buku('Laskar Pelangi', 'Andrea Hirata', 2005),
    new Buku('Negeri 5 Menara', 'Ahmad Fuadi', 2009),
    new Buku('Bumi Manusia', 'Pramoedya Ananta Toer', 1980),
];

foreach ($daftarBuku as $buku) {
    echo $buku->info() . "\n";
}
