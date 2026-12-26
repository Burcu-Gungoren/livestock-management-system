<?php

include '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lokasyon = $_POST['lokasyon'];
    $calisanlar = $_POST['calisanlar'];
  
    $sql = "INSERT INTO Ciftlikler (Lokasyon, Calisanlar) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$lokasyon, $calisanlar]);

    header("Location: /ciftlikler/index.php");

}

?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Çiftlik Ekle</title>
</head>
<body>
    <h1>Yeni Çiftlik Ekle</h1>
    <form method="post">
        Lokasyon: <input type="text" name="lokasyon" required> <br>
        Çalışan(lar): <input type="text" name="calisanlar" required> <br>

        <button type="submit">Ekle</button>
    </form>
</body>
</html>