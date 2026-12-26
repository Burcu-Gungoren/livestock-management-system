<?php
include '../includes/db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM SaglikKayitlari WHERE KayitID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    $kayit = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$kayit) {
        die("Kayıt bulunamadı.");
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $hayvanID = $_POST['hayvan_id'];
    $muayeneTarihi = $_POST['muayene_tarihi'];
    $yapilanIslemler = $_POST['yapilan_islemler'];
    $sonuc = $_POST['sonuc'];

    $sql = "UPDATE SaglikKayitlari SET HayvanID = ?, MuayeneTarihi = ?, YapilanIslemler = ?, Sonuc = ?
            WHERE KayitID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$hayvanID, $muayeneTarihi, $yapilanIslemler, $sonuc, $id]);

    header("Location: index.php");
}

$sqlHayvanlar = "SELECT HayvanID, Isim FROM Hayvanlar";
$stmtHayvanlar = $conn->query($sqlHayvanlar);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sağlık Kaydı Düzenle</title>
</head>
<body>
<h1>Sağlık Kaydı Düzenle</h1>
<form method="post">
    <input type="hidden" name="id" value="<?= $kayit['KayitID'] ?>">
    Hayvan:
    <select name="hayvan_id" required>
        <?php while ($row = $stmtHayvanlar->fetch(PDO::FETCH_ASSOC)): ?>
            <option value="<?= $row['HayvanID'] ?>" <?= $row['HayvanID'] == $kayit['HayvanID'] ? 'selected' : '' ?>>
                <?= $row['Isim'] ?>
            </option>
        <?php endwhile; ?>
    </select><br>
    Muayene Tarihi: <input type="date" name="muayene_tarihi" value="<?= $kayit['MuayeneTarihi'] ?>" required><br>
    Yapılan İşlemler: <textarea name="yapilan_islemler"><?= $kayit['YapilanIslemler'] ?></textarea><br>
    Sonuç: <input type="text" name="sonuc" value="<?= $kayit['Sonuc'] ?>"><br>
    <button type="submit">Güncelle</button>
</form>
</body>
</html>
