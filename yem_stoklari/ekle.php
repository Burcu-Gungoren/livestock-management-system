<?php

include '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $yemturu = $_POST['yem_turu'];
    $miktar = $_POST['miktar'];
    $tedarikci = $_POST['tedarikci'];
  
    $sql = "INSERT INTO YemStoklari (YemTuru, Miktar, Tedarikci) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$yemturu, $miktar, $tedarikci]);

    header("Location: /yem_stoklari/index.php");

}

?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Yem Stoğu Ekle</title>
</head>
<body>
    <h1>Yeni Yem Stoğu Ekle</h1>
    <form method="post">
        Yem Türü: <input type="text" name="yem_turu" required> <br>
        Yem Stok Miktarı: <input type="number" name="miktar" required> <br>
        Tedarikçi İsmi: <input type="text" name="tedarikci" required> <br>

        <button type="submit">Ekle</button>
    </form>
</body>
</html>