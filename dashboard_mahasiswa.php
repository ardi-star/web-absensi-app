<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

if($_SESSION['role'] != 'mahasiswa'){
    header("Location: dashboard_mahasiswa.php");
    exit;
}

include 'koneksi.php';

$nim = $_SESSION['nim'];

/* =========================
   FOTO MAHASISWA
========================= */

$queryFoto = mysqli_query($conn,"
SELECT foto,nama,nim
FROM users
WHERE nim='$nim'
");

$dataFoto = mysqli_fetch_assoc($queryFoto);

/* =========================
   DATA MAHASISWA
========================= */

$dataMahasiswa = mysqli_query($conn,"
SELECT * FROM mahasiswa
WHERE nim='$nim'
");

$totalSemester = mysqli_num_rows($dataMahasiswa);

$totalNilai = 0;
$chartNilai = [];

while($d = mysqli_fetch_assoc($dataMahasiswa)){

    $totalNilai += $d['nilai_akhir'];
    $chartNilai[] = $d['nilai_akhir'];
}

$rataRata = ($totalSemester > 0)
? $totalNilai / $totalSemester
: 0;

/* =========================
   JADWAL KULIAH
========================= */

$cekJadwal = mysqli_query($conn,"
SHOW TABLES LIKE 'jadwal_matkul'
");

$jadwalAda = mysqli_num_rows($cekJadwal);

if($jadwalAda > 0){

    $jadwalKuliah = mysqli_query($conn,"
    SELECT * FROM jadwal_matkul
    WHERE nim='$nim'
    ORDER BY hari,jam_mulai
    ");

}

/* =========================
   JADWAL UJIAN
========================= */

$cekUjian = mysqli_query($conn,"
SHOW TABLES LIKE 'jadwal_uts_uas'
");

$ujianAda = mysqli_num_rows($cekUjian);

if($ujianAda > 0){

    $jadwalUjian = mysqli_query($conn,"
    SELECT * FROM jadwal_uts_uas
    WHERE nim='$nim'
    ORDER BY tanggal ASC
    ");

}

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Mahasiswa</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#eef2f7;
}

/* ================= SIDEBAR ================= */

.sidebar{
    width:260px;
    height:100%;
    position:fixed;
    left:0;
    top:0;
    background:linear-gradient(180deg,#004aad,#002f6c);
    padding:25px 20px;
    overflow:hidden;
}

.profile{
    text-align:center;
    margin-bottom:40px;
}

.profile img{
    width:100px;
    height:100px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid white;
    margin-bottom:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.3);
}

.profile h2{
    color:white;
    font-size:22px;
    margin-bottom:8px;
}

.profile p{
    color:#dbe7ff;
    font-size:14px;
}

/* ================= MENU ================= */

.menu{
    list-style:none;
}

.menu li{
    margin-bottom:15px;
}

.menu a{
    display:flex;
    align-items:center;
    gap:15px;
    padding:15px;
    border-radius:15px;
    text-decoration:none;
    color:white;
    transition:0.3s;
    font-weight:600;
}

.menu a:hover{
    background:rgba(255,255,255,0.15);
    transform:translateX(5px);
}

.menu i{
    width:20px;
}

/* ================= MAIN ================= */

.main{
    margin-left:260px;
}

/* ================= NAVBAR ================= */

.navbar{
    background:white;
    padding:20px 35px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 3px 10px rgba(0,0,0,0.05);
}

.navbar h2{
    color:#004aad;
}

.logout{
    background:#dc3545;
    color:white;
    padding:12px 18px;
    border-radius:12px;
    text-decoration:none;
    font-weight:bold;
}

.logout:hover{
    background:#bb2d3b;
}

/* ================= CONTENT ================= */

.container{
    padding:30px;
}

/* ================= WELCOME ================= */

.welcome{
    background:linear-gradient(135deg,#004aad,#006eff);
    color:white;
    padding:35px;
    border-radius:25px;
    margin-bottom:30px;
    box-shadow:0 10px 30px rgba(0,74,173,0.2);
}

.welcome h1{
    margin-bottom:10px;
    font-size:34px;
}

/* ================= CARD ================= */

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
    margin-bottom:35px;
}

.card{
    background:white;
    padding:30px;
    border-radius:25px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-8px);
}

.card-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.card-icon{
    width:60px;
    height:60px;
    border-radius:18px;
    background:#eef4ff;
    color:#004aad;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:25px;
}

.card h3{
    color:#666;
    margin-bottom:10px;
}

.card h1{
    color:#004aad;
    font-size:32px;
}

/* ================= BOX ================= */

.box{
    background:white;
    padding:30px;
    border-radius:25px;
    margin-bottom:35px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.box h2{
    color:#004aad;
    margin-bottom:25px;
}

/* ================= JADWAL ================= */

.jadwal-item{
    background:#f8f9fc;
    padding:18px;
    border-radius:18px;
    margin-bottom:18px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.jadwal-info h4{
    color:#004aad;
    margin-bottom:8px;
}

.jam{
    background:#004aad;
    color:white;
    padding:10px 15px;
    border-radius:12px;
    font-size:14px;
    font-weight:bold;
}

/* ================= TABLE ================= */

.table-responsive{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#004aad;
    color:white;
    padding:15px;
}

table td{
    padding:15px;
    border-bottom:1px solid #eee;
    text-align:center;
}

table tr:hover{
    background:#f8f9fc;
}

/* ================= GRADE ================= */

.a{color:green;font-weight:bold;}
.b{color:#007bff;font-weight:bold;}
.c{color:orange;font-weight:bold;}
.d{color:brown;font-weight:bold;}
.e{color:red;font-weight:bold;}

/* ================= RESPONSIVE ================= */

@media(max-width:768px){

    .sidebar{
        position:relative;
        width:100%;
        height:auto;
    }

    .main{
        margin-left:0;
    }

    .cards{
        grid-template-columns:1fr;
    }

    .jadwal-item{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
    }

}

</style>

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">

   <div class="profile">

<?php

$foto = !empty($dataFoto['foto'])
? "foto/".$dataFoto['foto']
: "profil.jpg";

?>

<img
src="<?= $foto; ?>"
alt="Foto Mahasiswa">
<h2>
    <?= $_SESSION['nama']; ?>
</h2>
<p>
    NIM : <?= $_SESSION['nim']; ?>
</p>

</div>

    <ul class="menu">

        <li>
            <a href="#beranda">
                <i class="fas fa-house"></i>
                Beranda
            </a>
        </li>

        <li>
            <a href="#jadwal-kuliah">
                <i class="fas fa-calendar-days"></i>
                Jadwal Mata Kuliah
            </a>
        </li>

        <li>
            <a href="#jadwal-ujian">
                <i class="fas fa-file-pen"></i>
                Jadwal UTS / UAS
            </a>
        </li>

        <li>
            <a href="#nilai">
                <i class="fas fa-chart-line"></i>
                Statistik Nilai
            </a>
        </li>

    </ul>

</div>

<!-- MAIN -->
<div class="main">

    <!-- NAVBAR -->
    <div class="navbar">

        <h2>Sistem Akademik Universitas Pamulang</h2>

        <a href="logout.php" class="logout">
            <i class="fas fa-right-from-bracket"></i>
            Logout
        </a>

    </div>

    <div class="container">

        <!-- WELCOME -->
        <div class="welcome" id="beranda">

            <h1>Dashboard Mahasiswa</h1>

            <p>
                Selamat datang di Sistem Informasi Akademik Universitas Pamulang
            </p>

        </div>

        <!-- CARD -->
        <div class="cards">

            <div class="card">

                <div class="card-top">

                    <div>
                        <h3>Total Semester</h3>
                        <h1><?= $totalSemester; ?></h1>
                    </div>

                    <div class="card-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>

                </div>

            </div>

            <div class="card">

                <div class="card-top">

                    <div>
                        <h3>Rata-rata Nilai</h3>
                        <h1><?= number_format($rataRata,2); ?></h1>
                    </div>

                    <div class="card-icon">
                        <i class="fas fa-chart-column"></i>
                    </div>

                </div>

            </div>

            <div class="card">

                <div class="card-top">

                    <div>
                        <h3>Status Akademik</h3>

                        <h1>
                            <?= ($rataRata >= 65)
                            ? 'AKTIF'
                            : 'WARNING'; ?>
                        </h1>
                    </div>

                    <div class="card-icon">
                        <i class="fas fa-award"></i>
                    </div>

                </div>

            </div>

        </div>

        <!-- GRAFIK -->
        <div class="box" id="nilai">

            <h2>
                <i class="fas fa-chart-line"></i>
                Grafik Perkembangan Nilai
            </h2>

            <canvas id="myChart"></canvas>

        </div>

        <!-- JADWAL KULIAH -->
        <div class="box" id="jadwal-kuliah">

            <h2>
                <i class="fas fa-calendar-days"></i>
                Jadwal Mata Kuliah
            </h2>

            <?php if($jadwalAda > 0 && mysqli_num_rows($jadwalKuliah) > 0): ?>

                <?php while($j = mysqli_fetch_assoc($jadwalKuliah)): ?>

                <div class="jadwal-item">

                    <div class="jadwal-info">

                        <h4><?= $j['matkul']; ?></h4>

                        <p>
                            <?= $j['hari']; ?>
                            |
                            <?= $j['ruang']; ?>
                        </p>

                    </div>

                    <div class="jam">

                        <?= date('H:i',strtotime($j['jam_mulai'])); ?>
                        -
                        <?= date('H:i',strtotime($j['jam_selesai'])); ?>

                    </div>

                </div>

                <?php endwhile; ?>

            <?php else: ?>

                <p>Belum ada jadwal kuliah.</p>

            <?php endif; ?>

        </div>

        <!-- JADWAL UJIAN -->
        <div class="box" id="jadwal-ujian">

            <h2>
                <i class="fas fa-file-signature"></i>
                Jadwal UTS / UAS
            </h2>

            <?php if($ujianAda > 0 && mysqli_num_rows($jadwalUjian) > 0): ?>

                <?php while($u = mysqli_fetch_assoc($jadwalUjian)): ?>

                <div class="jadwal-item">

                    <div class="jadwal-info">

                        <h4><?= $u['matkul']; ?></h4>

                        <p>

                            <?= strtoupper($u['jenis']); ?>

                            |

                            <?= date('d M Y',strtotime($u['tanggal'])); ?>

                        </p>

                    </div>

                    <div class="jam">

                        <?= $u['jam']; ?>

                    </div>

                </div>

                <?php endwhile; ?>

            <?php else: ?>

                <p>Belum ada jadwal ujian.</p>

            <?php endif; ?>

        </div>

        <!-- TABLE -->
        <div class="box">

            <h2>
                <i class="fas fa-table"></i>
                Riwayat Nilai Mahasiswa
            </h2>

            <div class="table-responsive">

                <table>

                    <tr>
                        <th>Semester</th>
                        <th>Tugas</th>
                        <th>UTS</th>
                        <th>UAS</th>
                        <th>Nilai Akhir</th>
                        <th>Grade</th>
                        <th>Status</th>
                    </tr>

                    <?php

                    $semester = 1;

                    $data = mysqli_query($conn,"
                    SELECT * FROM mahasiswa
                    WHERE nim='$nim'
                    ");

                    while($row = mysqli_fetch_assoc($data)):

                    $class = strtolower($row['grade']);

                    ?>

                    <tr>

                        <td><?= $semester++; ?></td>

                        <td><?= $row['nilai_tugas']; ?></td>

                        <td><?= $row['nilai_uts']; ?></td>

                        <td><?= $row['nilai_uas']; ?></td>

                        <td><?= number_format($row['nilai_akhir'],2); ?></td>

                        <td class="<?= $class; ?>">
                            <?= $row['grade']; ?>
                        </td>

                        <td><?= $row['status']; ?></td>

                    </tr>

                    <?php endwhile; ?>

                </table>

            </div>

        </div>

    </div>

</div>

<script>

const ctx = document.getElementById('myChart');

new Chart(ctx, {

    type:'line',

    data:{

        labels:[
            'Semester 1',
            'Semester 2',
            'Semester 3',
            'Semester 4',
            'Semester 5',
            'Semester 6',
            'Semester 7',
            'Semester 8'
        ],

        datasets:[{

            label:'Perkembangan Nilai',

            data:<?= json_encode($chartNilai); ?>,

            borderColor:'#004aad',

            backgroundColor:'rgba(0,74,173,0.1)',

            fill:true,

            borderWidth:4,

            tension:0.4,

            pointBackgroundColor:'#004aad',

            pointRadius:5

        }]

    },

    options:{
        responsive:true
    }

});

</script>

</body>
</html>