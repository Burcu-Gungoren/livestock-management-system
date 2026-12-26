<?php

include '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tur = $_POST['tur'];
    $yas = $_POST['yas'];
    $isim = $_POST['isim'];
    $cinsiyet = $_POST['cinsiyet'];
    $saglikDurumu = $_POST['saglik_durumu'];

    $sql = "INSERT INTO Hayvanlar (Tur, Yas, Isim, Cinsiyet, SaglikDurumu) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$tur, $yas, $isim, $cinsiyet, $saglikDurumu]);

    header("Location: /hayvanlar/index.php");

}

?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Hayvan Ekle</title>
</head>
<body>
    <h1>Yeni Hayvan Ekle</h1>
    <form method="post">
        Tür: <input type="text" name="tur" required> <br>
        Yaş: <input type="number" name="yas" required> <br>
        İsim: <input type="text" name="isim" required> <br>
        Cinsiyet:
        <select name="cinsiyet" required>
            <option value="Erkek">Erkek</option>
            <option value="Dişi">Dişi</option>
        </select><br>
        Sağlık Durumu: <textarea name="saglik_durumu" ></textarea> <br>
        <button type="submit">Ekle</button>
    </form>
</body>
</html>