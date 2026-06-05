<?php

session_start();

include 'koneksi.php';

if(isset($_POST['login'])){

    $nim      = $_POST['nim'];
    $password = md5($_POST['password']);

    $query = mysqli_query($conn,"
        SELECT * FROM users
        WHERE nim='$nim'
        AND password='$password'
    ");

    if(mysqli_num_rows($query) > 0){

        $data = mysqli_fetch_assoc($query);

        $_SESSION['login'] = true;
        $_SESSION['id']    = $data['id'];
        $_SESSION['nama']  = $data['nama'];
        $_SESSION['nim']   = $data['nim'];
        $_SESSION['role']  = $data['role'];

        // LOGIN BERDASARKAN ROLE
        if($data['role'] == 'admin'){

            header("Location: input_nilai.php");

        }elseif($data['role'] == 'dosen'){

            header("Location: input_nilai.php");

        }else{

            header("Location: dashboard_mahasiswa.php");

        }

        exit;

    }else{

        $error = "Login gagal!";
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Sistem Akademik</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{

            height:100vh;

            display:flex;
            justify-content:center;
            align-items:center;

            position:relative;

            overflow:hidden;
        }

        /* BACKGROUND FOTO */
        body::before{

            content:'';

            position:absolute;

            top:0;
            left:0;

            width:100%;
            height:100%;

            background:
                linear-gradient(
                    rgba(0,0,0,0.5),
                    rgba(0,0,0,0.5)
                ),
                url('assets/unpam4.jpg');

            background-size:cover;
            background-position:center;
            background-repeat:no-repeat;

            z-index:-1;
        }

        .login-box{

            width:100%;
            max-width:420px;

            background:rgba(255,255,255,0.95);

            backdrop-filter:blur(10px);

            padding:35px;

            border-radius:20px;

            box-shadow:0 5px 25px rgba(0,0,0,0.3);
        }

        .logo{
            text-align:center;
            margin-bottom:15px;
        }

        .logo img{
            width:90px;
        }

        .login-box h1{
            text-align:center;
            margin-bottom:10px;
            color:#004aad;
            font-size:28px;
        }

        .login-box p{
            text-align:center;
            margin-bottom:25px;
            color:#666;
        }

        input{

            width:100%;

            padding:14px;

            margin-bottom:15px;

            border:1px solid #ccc;

            border-radius:10px;

            outline:none;

            transition:0.3s;
        }

        input:focus{

            border-color:#004aad;

            box-shadow:0 0 5px rgba(0,74,173,0.3);
        }

        button{

            width:100%;

            padding:14px;

            border:none;

            background:#004aad;

            color:white;

            border-radius:10px;

            cursor:pointer;

            font-size:15px;

            transition:0.3s;
        }

        button:hover{
            background:#00337a;
        }

        .error{

            background:#ffdede;

            color:red;

            padding:12px;

            border-radius:10px;

            margin-bottom:15px;

            text-align:center;
        }

        .footer{
            text-align:center;
            margin-top:20px;
            font-size:13px;
            color:#777;
        }

    </style>

</head>
<body>

<div class="login-box">

    <div class="logo">

        <img src="assets/logoUnpam.png" alt="Logo UNPAM">

    </div>

    <h1>LOGIN AKADEMIK</h1>

    <p>Mahasiswa / Dosen / Admin</p>

    <?php if(isset($error)){ ?>

        <div class="error">
            <?= $error; ?>
        </div>

    <?php } ?>

    <form method="POST">

        <input
            type="text"
            name="nim"
            placeholder="Masukkan NIM / Username"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Masukkan Password"
            required
        >

        <button type="submit" name="login">
            LOGIN
        </button>

    </form>

    <div class="footer">
        Universitas Pamulang © 2026
    </div>

</div>

</body>
</html>