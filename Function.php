<?php

// Function tanpa parameter
function salam() {
    echo "Halo Ilma Nur Ashfia\n";
}

salam();

echo "\n";


// Function dengan parameter
function perkenalan($nama, $jurusan) {
    echo "Nama saya $nama dari jurusan $jurusan\n";
}

perkenalan("Ilma Nur Ashfia", "PPLG");

echo "\n";


// Function dengan return value
function tambah($a, $b) {
    return $a + $b;
}

$hasil = tambah(10, 5);

echo "Hasil penjumlahan : $hasil\n";