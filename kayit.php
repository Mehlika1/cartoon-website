<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cartoon</title>

    <style>
        body {
            background-image: url('wallpaper4.jpg'); /* İlgili resim dosyasının adını ve uzantısını buraya yazın */
            background-size: cover; /* Resmin arka planı kaplamasını sağlar */
            background-repeat: no-repeat; /* Resmin tekrarlanmasını engeller */
            margin:0;
        }
        .benne-regular {
          font-family: "Benne", serif;
          font-weight: 400;
          font-style: normal;
        }
        #ana{
            border:10px solid #444444;
            width:99%;
            height:70px;
            background-color:#444444;
        }

        #ana2{
            border-top:1px solid white;
            width:100%;
            height:50px;
            margin:0;
            padding:0;
            background-color:#444444;
        }

        #orta{
            border:9px solid #ed8815;
            color: white;
            border-radius: 25px;
            width:410px;
            height:440px;
            background-color:white;
            margin-top:120px;
            padding-top:30px;
            opacity:0.954;
            background-image: url('wallpaper2.jpg'); /* İlgili resim dosyasının adını ve uzantısını buraya yazın */
            background-size: cover; /* Resmin arka planı kaplamasını sağlar */
            background-repeat: no-repeat; /* Resmin tekrarlanmasını engeller */
        }
        h1{
            margin: 10px;
            color:white;
            font-size:40px;
        }
        h3{
            margin: 10px;
            float:left;
            color:white;
        }
        h2{
            font-size: 36px;
            font-weight: normal;
        }
        .yazi{
            text-align:center;

        }
        
    </style>
</head>
<body>
    <div id="ana">
        <center><h1>Eğlenceye Hazır Olun!</h1><center>
    </div>

    <div id="ana2">
        <center><h3 style="padding-left:38%;">Zaten kayıtlı mısınız? &nbsp;&nbsp;&nbsp; Buradan devam edin </h3></center> 
        <input style="width:130px;height:25px;margin:10px;margin-right:600px;border:3px solid white;
        border-radius:4px;" type="button" value="Giriş"><center>
    </div>
<br>
    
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
                <th><input style="font-weight:bold;font-size:18px;margin-top:40px;width:130px; height:40px;border-radius:10px;border:2px solid black;" type="submit" value="Kayıt Ol" ></th>
            </tr>
    </div>
    
    <center>
    <script>
        function validateForm() {
            var kadi = document.getElementById('kadi').value;
            var sifre = document.getElementById('sifre').value;

            if (kadi.trim() === '' || sifre.trim() === '') {
                alert('Lütfen tüm alanları doldurun.');
                return false;
            }
            return true;
        }
    </script>
</body>
</html>
<?php
require_once "ayar.php";

if ($_POST) {
    $kadi = $_POST['kadi'];
    $sifre = $_POST['sifre'];

    if (empty($kadi) || empty($sifre)) {
        echo '<script>alert("Lütfen tüm alanları doldurun.");</script>';
    } else {
        $stmt = $db->prepare("INSERT INTO kayit (kadi, sifre) VALUES (:kadi, :sifre)");
        $stmt->bindParam(':kadi', $kadi);
        $stmt->bindParam(':sifre', $sifre);

        $kayit = $stmt->execute();

        if ($kayit) {
            header("Location: giris.php");
            exit();
        } else {
            echo '<div class="alert alert-danger" role="alert">Kayıt olunamadı!</div>';
        }
    }
}
?>
