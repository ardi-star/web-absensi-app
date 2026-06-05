<?php

session_start();

// =======================
// CEK LOGIN
// =======================
if(!isset($_SESSION['login'])){

    header("Location: login.php");
    exit;
}

// =======================
// KHUSUS ADMIN & DOSEN
// =======================
if(
    $_SESSION['role'] != 'admin'
    &&
    $_SESSION['role'] != 'dosen'
){

    header("Location: dashboard.php");
    exit;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';

// =======================
// PROSES SIMPAN DATA
// =======================
if (isset($_POST['submit'])) {

    $nama  = htmlspecialchars($_POST['nama']);
    $nim   = htmlspecialchars($_POST['nim']);
    $prodi = htmlspecialchars($_POST['prodi']);

    $uts    = $_POST['uts'];
    $uas    = $_POST['uas'];
    $tugas  = $_POST['tugas'];

    // HITUNG NILAI AKHIR
    $nilai_akhir = ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.5);

    // GRADE
    if($nilai_akhir >= 85){

        $grade = "A";
        $keterangan = "Sangat Baik";

    } elseif($nilai_akhir >= 75){

        $grade = "B";
        $keterangan = "Baik";

    } elseif($nilai_akhir >= 65){

        $grade = "C";
        $keterangan = "Cukup";

    } elseif($nilai_akhir >= 50){

        $grade = "D";
        $keterangan = "Kurang";

    } else {

        $grade = "E";
        $keterangan = "Gagal";
    }

    // STATUS
    $status = ($nilai_akhir >= 65)
    ? "LULUS"
    : "TIDAK LULUS";

    // INSERT DATABASE
    $query = "INSERT INTO mahasiswa
    (
        nama,
        nim,
        prodi,
        nilai_tugas,
        nilai_uts,
        nilai_uas,
        nilai_akhir,
        grade,
        keterangan,
        status
    )

    VALUES

    (
        '$nama',
        '$nim',
        '$prodi',
        '$tugas',
        '$uts',
        '$uas',
        '$nilai_akhir',
        '$grade',
        '$keterangan',
        '$status'
    )";

    if(mysqli_query($conn, $query)){

        echo "
        <script>
            alert('Data berhasil disimpan');
            window.location='input_nilai.php';
        </script>
        ";

    } else {

        die("Error : " . mysqli_error($conn));
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Input Nilai Mahasiswa</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:Arial, sans-serif;
            background:#eef2f7;
        }

        .navbar{

            background:#004aad;
            color:white;

            padding:15px 30px;

            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .navbar h2{
            font-size:22px;
        }

        .navbar a{

            background:red;
            color:white;

            text-decoration:none;

            padding:10px 15px;

            border-radius:8px;

            margin-left:10px;
        }

        .container{

            max-width:1200px;
            margin:30px auto;

            background:white;

            border-radius:20px;

            overflow:hidden;

            box-shadow:0 5px 20px rgba(0,0,0,0.1);
        }

        .header{

            background:linear-gradient(135deg,#004aad,#006eff);

            color:white;

            text-align:center;

            padding:30px;
        }

        .header img{
            width:100px;
            margin-bottom:10px;
        }

        .header h1{
            font-size:32px;
            margin-bottom:5px;
        }

        .content{
            padding:30px;
        }

        .statistik{

            display:grid;

            grid-template-columns:
            repeat(auto-fit,minmax(250px,1fr));

            gap:20px;

            margin-bottom:25px;
        }

        .box{

            background:white;

            border-radius:15px;

            padding:25px;

            box-shadow:0 5px 15px rgba(0,0,0,0.08);

            border-left:5px solid #004aad;
        }

        .box h3{
            color:#666;
            margin-bottom:10px;
        }

        .box h1{
            color:#004aad;
        }

        .card{

            background:#fff;

            border-radius:15px;

            padding:25px;

            margin-bottom:30px;

            border:1px solid #ddd;
        }

        .card h2{

            margin-bottom:20px;

            color:#004aad;
        }

        .row{

            display:flex;

            gap:20px;

            margin-bottom:15px;
        }

        .col{
            flex:1;
        }

        label{

            display:block;

            margin-bottom:6px;

            font-weight:bold;
        }

        input, select{

            width:100%;

            padding:12px;

            border:1px solid #ccc;

            border-radius:8px;

            font-size:14px;
        }

        input:focus{

            outline:none;

            border-color:#004aad;

            box-shadow:0 0 5px rgba(0,74,173,0.3);
        }

        button{

            background:#004aad;

            color:white;

            border:none;

            padding:14px;

            width:100%;

            border-radius:10px;

            cursor:pointer;

            font-size:16px;

            margin-top:10px;

            transition:0.3s;
        }

        button:hover{
            background:#00337a;
        }

        .table-responsive{
            overflow-x:auto;
        }

        table{

            width:100%;

            border-collapse:collapse;

            min-width:1100px;
        }

        table th{

            background:#004aad;

            color:white;

            padding:14px;
        }

        table td{

            padding:12px;

            text-align:center;

            border-bottom:1px solid #ddd;
        }

        table tr:hover{
            background:#f8f9fa;
        }

        .badge{

            padding:6px 12px;

            border-radius:20px;

            color:white;

            font-size:12px;

            font-weight:bold;
        }

        .a{ background:green; }
        .b{ background:#007bff; }
        .c{ background:orange; }
        .d{ background:brown; }
        .e{ background:red; }

        .lulus{
            color:green;
            font-weight:bold;
        }

        .tidak{
            color:red;
            font-weight:bold;
        }

        .footer{

            background:#f1f1f1;

            padding:15px;

            text-align:center;

            color:#666;

            font-size:14px;
        }

        @media(max-width:768px){

            .row{
                flex-direction:column;
            }

            .navbar{

                flex-direction:column;

                gap:15px;

                text-align:center;
            }

            .header h1{
                font-size:24px;
            }

            .content{
                padding:15px;
            }
        }

    </style>

</head>
<body>

<div class="navbar">

    <h2>Panel Admin / Dosen</h2>

    <div>

        <?= $_SESSION['nama']; ?>
        (<?= $_SESSION['role']; ?>)

        <a href="logout.php">
            Logout
        </a>

    </div>

</div>

<?php

$totalMahasiswa = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM mahasiswa")
);

$rataNilai = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT AVG(nilai_akhir) as rata FROM mahasiswa"
    )
);

?>

<div class="container">

    <!-- HEADER -->
    <div class="header">

        <img src="logounpam.png">

        <h1>UNIVERSITAS PAMULANG</h1>

        <p>Sistem Informasi Penilaian Akademik Mahasiswa</p>

    </div>

    <div class="content">

        <!-- STATISTIK -->
        <div class="statistik">

            <div class="box">

                <h3>Total Mahasiswa</h3>

                <h1>
                    <?= $totalMahasiswa; ?>
                </h1>

            </div>

            <div class="box">

                <h3>Rata-rata Nilai</h3>

                <h1>
                    <?= number_format($rataNilai['rata'],2); ?>
                </h1>

            </div>

        </div>

       
<!-- FORM INPUT DATA MAHASISWA -->


<div class="card">

    <h2>Form Input Data Mahasiswa</h2>

    <form method="POST">

        <div class="row">

            <div class="col">

                <label>Nama Mahasiswa</label>

                <input
                    type="text"
                    name="nama"
                    required
                >

            </div>

            <div class="col">

                <label>NIM</label>

                <input
                    type="text"
                    name="nim"
                    required
                >

            </div>

        </div>

        <div class="row">

            <div class="col">

                <label>Program Studi</label>

                <select name="prodi" required>

                    <option value="">
                        -- Pilih Prodi --
                    </option>

                    <option>
                        Teknik Informatika
                    </option>

                    <option>
                        Sistem Informasi
                    </option>

                    <option>
                        Manajemen
                    </option>

                    <option>
                        Akuntansi
                    </option>

                </select>

            </div>

            <div class="col">

                <label>Nilai Tugas</label>

                <input
                    type="number"
                    name="tugas"
                    min="0"
                    max="100"
                    required
                >

            </div>

        </div>

        <div class="row">

            <div class="col">

                <label>Nilai UTS</label>

                <input
                    type="number"
                    name="uts"
                    min="0"
                    max="100"
                    required
                >

            </div>

            <div class="col">

                <label>Nilai UAS</label>

                <input
                    type="number"
                    name="uas"
                    min="0"
                    max="100"
                    required
                >

            </div>

        </div>

        <button type="submit" name="submit">

            Simpan Data Mahasiswa

        </button>

    </form>

</div>

<!-- ===================================================== -->
<!-- FORM INPUT JADWAL KULIAH -->
<!-- ===================================================== -->

<div class="card">

    <h2>Form Input Jadwal Mata Kuliah</h2>

    <form method="POST" action="simpan_jadwal.php">

        <div class="row">

            <div class="col">

                <label>NIM Mahasiswa</label>

                <input
                    type="text"
                    name="nim"
                    required
                >

            </div>

            <div class="col">

                <label>Mata Kuliah</label>

                <input
                    type="text"
                    name="matkul"
                    required
                >

            </div>

        </div>

        <div class="row">

            <div class="col">

                <label>Dosen Pengampu</label>

                <input
                    type="text"
                    name="dosen"
                    required
                >

            </div>

            <div class="col">

                <label>Hari</label>

                <select name="hari" required>

                    <option value="">
                        -- Pilih Hari --
                    </option>

                    <option>Senin</option>
                    <option>Selasa</option>
                    <option>Rabu</option>
                    <option>Kamis</option>
                    <option>Jumat</option>
                    <option>Sabtu</option>

                </select>

            </div>

        </div>

        <div class="row">

            <div class="col">

                <label>Jam Mulai</label>

                <input
                    type="time"
                    name="jam_mulai"
                    required
                >

            </div>

            <div class="col">

                <label>Jam Selesai</label>

                <input
                    type="time"
                    name="jam_selesai"
                    required
                >

            </div>

        </div>

        <div class="row">

            <div class="col">

                <label>Ruangan</label>

                <input
                    type="text"
                    name="ruang"
                    required
                >

            </div>

        </div>

        <button type="submit" name="simpan_jadwal">

            Simpan Jadwal Kuliah

        </button>

    </form>

</div>

<!-- ===================================================== -->
<!-- FORM INPUT JADWAL UTS / UAS -->
<!-- ===================================================== -->

<div class="card">

    <h2>Form Input Jadwal UTS / UAS</h2>

    <form method="POST" action="simpan_ujian.php">

        <div class="row">

            <div class="col">

                <label>NIM Mahasiswa</label>

                <input
                    type="text"
                    name="nim"
                    required
                >

            </div>

            <div class="col">

                <label>Mata Kuliah</label>

                <input
                    type="text"
                    name="matkul"
                    required
                >

            </div>

        </div>

        <div class="row">

            <div class="col">

                <label>Jenis Ujian</label>

                <select name="jenis" required>

                    <option value="">
                        -- Pilih Jenis --
                    </option>

                    <option value="UTS">
                        UTS
                    </option>

                    <option value="UAS">
                        UAS
                    </option>

                </select>

            </div>

            <div class="col">

                <label>Tanggal Ujian</label>

                <input
                    type="date"
                    name="tanggal"
                    required
                >

            </div>

        </div>

        <div class="row">

            <div class="col">

                <label>Jam Ujian</label>

                <input
                    type="time"
                    name="jam"
                    required
                >

            </div>

            <div class="col">

                <label>Ruangan</label>

                <input
                    type="text"
                    name="ruang"
                    required
                >

            </div>

        </div>

        <button type="submit" name="simpan_ujian">

            Simpan Jadwal Ujian

        </button>

    </form>

</div>

        <!-- TABEL -->
        <div class="card">

            <h2>Data Nilai Mahasiswa</h2>

            <div class="table-responsive">

                <table>

                    <tr>

                        <th>No</th>
                        <th>Nama</th>
                        <th>NIM</th>
                        <th>Prodi</th>
                        <th>Tugas</th>
                        <th>UTS</th>
                        <th>UAS</th>
                        <th>Nilai Akhir</th>
                        <th>Grade</th>
                        <th>Keterangan</th>
                        <th>Status</th>

                    </tr>

                    <?php

                    $no = 1;

                    $data = mysqli_query(
                        $conn,
                        "SELECT * FROM mahasiswa ORDER BY id DESC"
                    );

                    while($row = mysqli_fetch_assoc($data)){

                        $class = strtolower($row['grade']);

                        $statusClass =
                        ($row['status'] == 'LULUS')
                        ? 'lulus'
                        : 'tidak';

                    ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td><?= $row['nama']; ?></td>

                        <td><?= $row['nim']; ?></td>

                        <td><?= $row['prodi']; ?></td>

                        <td><?= $row['nilai_tugas']; ?></td>

                        <td><?= $row['nilai_uts']; ?></td>

                        <td><?= $row['nilai_uas']; ?></td>

                        <td>

                            <b>
                                <?= number_format($row['nilai_akhir'],2); ?>
                            </b>

                        </td>

                        <td>

                            <span class="badge <?= $class; ?>">

                                <?= $row['grade']; ?>

                            </span>

                        </td>

                        <td>
                            <?= $row['keterangan']; ?>
                        </td>

                        <td class="<?= $statusClass; ?>">

                            <?= $row['status']; ?>

                        </td>

                    </tr>

                    <?php } ?>

                </table>

            </div>

        </div>

    </div>

    <div class="footer">

        © 2026 Universitas Pamulang |
        Sistem Akademik Mahasiswa

    </div>

</div>

</body>
</html>