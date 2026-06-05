<?php
include 'koneksi.php';

$no = $_POST['no'];
$nama = $_POST['nama'];
$ipk = $_POST['ipk'];
$prodi = $_POST['program_studi'];

mysqli_query($conn, "INSERT INTO mahasiswa (no, nama, ipk, program_studi) VALUES ('$no', '$nama', '$ipk', '$prodi')");

header("Location: index.php");
?>