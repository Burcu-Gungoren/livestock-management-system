<?php
include '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hayvanID = $_POST['hayvan_id'];
    $muayeneTarihi = $_POST['muayene_tarihi'];
    $yapilanIslemler = $_POST['yapilan_islemler'];
    $sonuc = $_POST['sonuc'];

    $sql = "INSERT INTO SaglikKayitlari (HayvanID, MuayeneTarihi, YapilanIslemler, Sonuc)
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$hayvanID, $muayeneTarihi, $yapilanIslemler, $sonuc]);

    header("Location: index.php");
}

$sqlHayvanlar = "SELECT HayvanID, Isim FROM Hayvanlar";
$stmtHayvanlar = $conn->query($sqlHayvanlar);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Yeni Sağlık Kaydı Ekle</title>
</head>
<body>
<h1>Yeni Sağlık Kaydı Ekle</h1>
<form method="post">
    Hayvan:
    <select name="hayvan_id" required>
        <?php while ($row = $stmtHayvanlar->fetch(PDO::FETCH_ASSOC)): ?>
            <option value="<?= $row['HayvanID'] ?>"><?= $row['Isim'] ?></option>
        <?php endwhile; ?>
    </select><br>
    Muayene Tarihi: <input type="date" name="muayene_tarihi" required><br>
    Yapılan İşlemler: <textarea name="yapilan_islemler"></textarea><br>
    Sonuç: <input type="text" name="sonuc"><br>
    <button type="submit">Ekle</button>
</form>
</body>
</html>
