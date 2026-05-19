<?php

// Array biasa / indexed array
$nama = ["Ilma", "Nur", "Ashfia"];

var_dump($nama);

echo "Nama pertama : ";
echo $nama[0];
echo "\n";


// Array campuran
$data = ["Ilma Nur Ashfia", 16, true];

var_dump($data);


// Associative Array
$mahasiswi = [
    "nama" => "Ilma Nur Ashfia",
    "umur" => 16,
    "jurusan" => "PPLG"
];

var_dump($mahasiswi);

echo "Nama Mahasiswi : ";
echo $mahasiswi["nama"];
echo "\n";