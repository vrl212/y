<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, $_POST['name']);
    $komentar = mysqli_real_escape_string($conn, $_POST['comment']);

    if (!empty($nama) && !empty($komentar)) {
        $sql = "INSERT INTO komentar (nama, komentar) VALUES ('$nama', '$komentar')";
        if (mysqli_query($conn, $sql)) {
            header("Location: index.php"); // kembali ke halaman utama
            exit;
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>
