<?php

// Koneksi database
$koneksi = mysqli_connect("localhost", "root", "", "sekolah");


// ====================
// CREATE (Tambah Data)
// ====================
$tambah = "INSERT INTO siswa (nama, jurusan)
VALUES ('Ilma Nur Ashfia', 'PPLG')";

mysqli_query($koneksi, $tambah);

echo "Data berhasil ditambahkan";
echo "<br><br>";


// ====================
// READ (Tampilkan Data)
// ====================
$data = mysqli_query($koneksi, "SELECT * FROM siswa");

while ($row = mysqli_fetch_assoc($data)) {

    echo "ID : " . $row['id'] . "<br>";
    echo "Nama : " . $row['nama'] . "<br>";
    echo "Jurusan : " . $row['jurusan'] . "<br><br>";
}


// ====================
// UPDATE (Ubah Data)
// ====================
$update = "UPDATE siswa 
SET jurusan='RPL'
WHERE nama='Ilma Nur Ashfia'";

mysqli_query($koneksi, $update);

echo "Data berhasil diupdate";
echo "<br><br>";


// ====================
// DELETE (Hapus Data)
// ====================
$delete = "DELETE FROM siswa 
WHERE nama='Ilma Nur Ashfia'";

mysqli_query($koneksi, $delete);

echo "Data berhasil dihapus";

?>