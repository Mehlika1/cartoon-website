<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cartoon</title>

    <style>
        body {
            background-image: url('girisresim.jpg'); /* İlgili resim dosyasının adını ve uzantısını buraya yazın */
            background-size: cover; /* Resmin arka planı kaplamasını sağlar */
            background-repeat: no-repeat; /* Resmin tekrarlanmasını engeller */
            margin:0;
        }
        #orta{
            border:7px solid #e06666;
            color:black;
            border-radius:12px;
            width:390px;
            height:460px;
            background-color:white;
            margin-top:240px;
            opacity:0.850;
        }
        h2{
            font-size: 36px;
            font-weight: normal;
            padding-top:15px;
        }
        button:hover{
            background-color:pink;
            color:white;
        }
    </style>
</head>
<body>
    <center>
    <div id="orta">
        <form method="post">
            <table border="0">
            <tr>
                <th><h2>Kullanıcı Adı</h2></th>
            </tr>
            <tr>
                <td><input style="width:235px; height:26px;border-radius:10px;" type="text" name="kadi"></td>
            </tr>
            <tr>
                <th><h2>Şifre</h2></th>
            </tr>
            <tr>
                <td><input style="width:235px; height:26px;border-radius:10px;" type="password" name="sifre" ></td>
            </tr>
            <tr>
                <th><button style="font-weight:bold;font-size:18px;margin-top:40px;width:180px; height:40px;border-radius:10px;border:2px solid #bcbcbc;" type="submit">Giriş</th>
            </tr>
    </div>
    </center>
</body>
</html>
<?php

?>
<?php
session_start();
require_once "ayar.php";

if ($_POST) {
    $kadi = $_POST['kadi'];
    $sifre = $_POST['sifre'];

    $stmt = $db->prepare("SELECT * FROM kayit WHERE kadi = :kadi AND sifre = :sifre");
    $stmt->bindParam(':kadi', $kadi);
    $stmt->bindParam(':sifre', $sifre);

    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $_SESSION['kadi'] = $kadi; // Kullanıcı adını oturumda sakla
        header("Location: cartoon.html"); // Başarılı giriş, yönlendir
        exit();
    } else {
        echo '<div class="alert alert-danger" role="alert">Kullanıcı adı veya şifre yanlış!</div>';
    }
}
?>
