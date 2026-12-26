<?php
include '../includes/db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM Satislar WHERE SatisID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    $satis = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$satis) {
        die("Satis bulunamadı.");
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $urunID = $_POST['urun_id'];
    $fiyat = $_POST['fiyat'];
    $tarih = $_POST['tarih'];
   

    $sql = "UPDATE Satislar SET UrunID = ?, Tarih = ?, Fiyat = ?
            WHERE UrunID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$urunID, $tarih, $fiyat, $id]);

    header("Location: index.php");
}

$sqlUrunler = "SELECT UrunID, UrunTuru FROM Urunler";
$stmtUrunler = $conn->query($sqlUrunler);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Satış Düzenle</title>
</head>
<body>
<h1>Satış Kaydı Düzenle</h1>
<form method="post">
    <input type="hidden" name="id" value="<?= $satis['SatisID'] ?>">
    Hayvan:
    <select name="urunn_id" required>
        <?php while ($row = $stmtUrunler->fetch(PDO::FETCH_ASSOC)): ?>
            <option value="<?= $row['UrunID'] ?>" <?= $row['UrunID'] == $satis['UrunID'] ? 'selected' : '' ?>>
                <?= $row['UrunTuru'] ?>
            </option>
        <?php endwhile; ?>
    </select><br>
    Tarih: <input type="date" name="tarih" value="<?= $satis['Tarih'] ?>" required><br>
    Fiyat: <input type="number" name="fiyat" value="<?= $satis['Fiyat'] ?>"><br>
    <button type="submit">Güncelle</button>
</form>
</body>
</html>
