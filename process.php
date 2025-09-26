<?php
include "database.php";

$nama = $_POST['nama_produk'];
$password = $_POST['password'];
$kategori = $_POST['kategori'];
$fitur = isset($_POST['fitur']) ? implode(", ", $_POST['fitur']) : "";
$status = $_POST['status'];
$deskripsi = $_POST['deskripsi'];

$sql = "INSERT INTO produk (nama_produk, password_user, kategori, fitur, status, deskripsi) 
        VALUES ('$nama', '$password', '$kategori', '$fitur', '$status', '$deskripsi')";

if (mysqli_query($conn, $sql)) {
    echo "Data berhasil disimpan!";
} else {
    echo "Error: " . mysqli_error($conn);
}
