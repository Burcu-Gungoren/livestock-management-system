<?php

include '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $urunturu = $_POST['urun_turu'];
    $stokmiktari = $_POST['stok_miktari'];
   
    $sql = "INSERT INTO Urunler (UrunTuru, StokMiktari) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$urunturu, $stokmiktari]);

    header("Location: /urunler/index.php");

}

?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Ürün Ekle</title>
</head>
<body>
    <h1>Yeni Ürün Ekle</h1>
    <form method="post">
        Ürün Türü: <input type="text" name="urun_turu" required> <br>
        Stok Miktarı: <input type="number" name="stok_miktari" required> <br>
        
        <button type="submit">Ekle</button>
    </form>
</body>
</html>