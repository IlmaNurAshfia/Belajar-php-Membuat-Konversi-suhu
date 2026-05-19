<?php

$nama = "Ilma Nur Ashfia";

echo "String asli : ";
var_dump($nama);

echo "\n";


// strlen() -> menghitung jumlah karakter
echo "Jumlah karakter : ";
var_dump(strlen($nama));

echo "\n";


// strtoupper() -> mengubah menjadi huruf besar
echo "Huruf besar : ";
var_dump(strtoupper($nama));

echo "\n";


// strtolower() -> mengubah menjadi huruf kecil
echo "Huruf kecil : ";
var_dump(strtolower($nama));

echo "\n";


// str_replace() -> mengganti kata
echo "Ganti kata : ";
var_dump(str_replace("Ashfia", "Putri", $nama));

echo "\n";


// substr() -> mengambil sebagian string
echo "Ambil sebagian string : ";
var_dump(substr($nama, 0, 4));

echo "\n";


// explode() -> memecah string menjadi array
$data = explode(" ", $nama);

echo "Hasil explode : ";
var_dump($data);

echo "\n";


// implode() -> menggabungkan array menjadi string
$buah = ["Apel", "Mangga", "Jeruk"];

echo "Hasil implode : ";
var_dump(implode(", ", $buah));