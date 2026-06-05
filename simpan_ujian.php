<?php

include 'koneksi.php';

if(isset($_POST['simpan_ujian'])){

    $nim      = $_POST['nim'];
    $matkul   = $_POST['matkul'];
    $jenis    = $_POST['jenis'];
    $tanggal  = $_POST['tanggal'];
    $jam      = $_POST['jam'];
    $ruang    = $_POST['ruang'];

    mysqli_query($conn,"
    INSERT INTO jadwal_uts_uas
    (
        nim,
        matkul,
        jenis,
        tanggal,
        jam,
        ruang
    )

    VALUES
    (
        '$nim',
        '$matkul',
        '$jenis',
        '$tanggal',
        '$jam',
        '$ruang'
    )
    ");

    echo "
    <script>
        alert('Jadwal ujian berhasil ditambahkan');
        window.location='input_nilai.php';
    </script>
    ";
}

?>