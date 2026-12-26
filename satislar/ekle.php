<?php
include '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $urunID = $_POST['urun_id'];
    $tarih = $_POST['tarih'];
    $fiyat = $_POST['fiyat'];
 

    $sql = "INSERT INTO Satislar (UrunID, Tarih, Fiyat)
            VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([ $urunID, $tarih, $fiyat]);

    header("Location: index.php");
}

$sqlUrunler = "SELECT UrunID, UrunTuru FROM Urunler";
$stmtUrunler = $conn->query($sqlUrunler);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Yeni Sağlık Kaydı Ekle</title>
</head>
<body>
<h1>Yeni Sağlık Kaydı Ekle</h1>
<form method="post">
    Ürün:
    <select name="urun_id" required>
        <?php while ($row = $stmtUrunler->fetch(PDO::FETCH_ASSOC)): ?>
            <option value="<?= $row['UrunID'] ?>"><?= $row['UrunTuru'] ?></option>
        <?php endwhile; ?>
    </select><br>
    Tarih: <input type="date" name="tarih" required><br>
    Fiyat: <input type="number" name="fiyat"><br>
    
    <button type="submit">Ekle</button>
</form>
</body>
</html>
