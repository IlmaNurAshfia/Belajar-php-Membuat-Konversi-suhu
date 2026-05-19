<?php

// Percabangan IF ELSE
$nilai = 85;

if ($nilai >= 75) {
    echo "Selamat Ilma Nur Ashfia, Anda Lulus\n";
} else {
    echo "Maaf Ilma Nur Ashfia, Anda Tidak Lulus\n";
}


// Percabangan ELSEIF
$nilai2 = 90;

if ($nilai2 >= 90) {
    echo "Grade A\n";
} elseif ($nilai2 >= 80) {
    echo "Grade B\n";
} elseif ($nilai2 >= 70) {
    echo "Grade C\n";
} else {
    echo "Grade D\n";
}


// Percabangan SWITCH
$hari = "Senin";

switch ($hari) {
    case "Senin":
        echo "Hari ini upacara\n";
        break;

    case "Selasa":
        echo "Hari belajar\n";
        break;

    case "Rabu":
        echo "Hari olahraga\n";
        break;

    default:
        echo "Hari biasa\n";
}