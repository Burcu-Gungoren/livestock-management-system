<?php

include '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $isim = $_POST['isim'];
    $gorev = $_POST['gorev'];
    $iletisimBilgileri = $_POST['iletisim_bilgileri'];
  
    $sql = "INSERT INTO Calisanlar (Isim, Gorev, IletisimBilgileri) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$isim, $gorev, $iletisimBilgileri]);

    header("Location: /calisanlar/index.php");

}

?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Çalışan Ekle</title>
</head>
<body>
    <h1>Yeni Çalışan Ekle</h1>
    <form method="post">
        İsim: <input type="text" name="isim" required> <br>
        Görev: <input type="text" name="gorev" required> <br>
        İletişim Bilgileri: <input type="text" name="iletisim_bilgileri" required> <br>

        <button type="submit">Ekle</button>
    </form>
</body>
</html>