<?php

// NULL
$nama = "Ilma Nur Ashfia";

$nama = null;

echo "Isi variabel nama : ";
var_dump($nama);

echo "\n";


// Mengecek NULL
$umur = null;

var_dump(is_null($umur));

echo "\n";


// Casting Tipe Data
$angkaString = "100";

echo "Tipe data sebelum casting : ";
var_dump($angkaString);

$angkaInteger = (int)$angkaString;

echo "Tipe data sesudah casting : ";
var_dump($angkaInteger);

echo "\n";


// Casting Integer ke String
$nilai = 90;

$nilaiString = (string)$nilai;

echo "Casting integer ke string : ";
var_dump($nilaiString);

echo "\n";


// Casting Boolean
$bool = true;

$boolInteger = (int)$bool;

echo "Casting boolean ke integer : ";
var_dump($boolInteger);