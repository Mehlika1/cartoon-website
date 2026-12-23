<?php
try {
    $db = new PDO("mysql:host=localhost;dbname=giris", "root", "");
} catch (PDOException $e) {
    echo 'HATA: ' . $e->getMessage();
}
?>
