<?php

// Perulangan FOR
for ($i = 1; $i <= 5; $i++) {
    echo "Perulangan FOR ke-$i\n";
}

echo "\n";


// Perulangan WHILE
$angka = 1;

while ($angka <= 5) {
    echo "Perulangan WHILE ke-$angka\n";
    $angka++;
}

echo "\n";


// Perulangan FOREACH
$nama = ["Ilma", "Nur", "Ashfia"];

foreach ($nama as $data) {
    echo "Nama : $data\n";
}