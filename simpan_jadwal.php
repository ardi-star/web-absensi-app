<?php

include 'koneksi.php';

if(isset($_POST['simpan_jadwal'])){

    $nim          = $_POST['nim'];
    $matkul       = $_POST['matkul'];
    $dosen        = $_POST['dosen'];
    $hari         = $_POST['hari'];
    $jam_mulai    = $_POST['jam_mulai'];
    $jam_selesai  = $_POST['jam_selesai'];
    $ruang        = $_POST['ruang'];

    mysqli_query($conn,"
    INSERT INTO jadwal_matkul
    (
        nim,
        matkul,
        dosen,
        hari,
        jam_mulai,
        jam_selesai,
        ruang
    )

    VALUES
    (
        '$nim',
        '$matkul',
        '$dosen',
        '$hari',
        '$jam_mulai',
        '$jam_selesai',
        '$ruang'
    )
    ");

    echo "
    <script>
        alert('Jadwal kuliah berhasil ditambahkan');
        window.location='input_nilai.php';
    </script>
    ";
}

?>