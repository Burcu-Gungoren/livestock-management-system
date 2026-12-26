<?php
include '../includes/db_connect.php';

$sqlHayvanlar = "SELECT HayvanID, Isim FROM Hayvanlar";
$stmtHayvanlar = $conn->query($sqlHayvanlar);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hayvanID = $_POST['hayvan_id'];
    $tarih = $_POST['tarih'];
    $veteriner = $_POST['veteriner'];
    $randevuSebebi = $_POST['randevu_sebebi'];

    $sql = "INSERT INTO Randevular (HayvanID, Tarih, Veteriner, RandevuSebebi) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$hayvanID, $tarih, $veteriner, $randevuSebebi]);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Yeni Randevu Ekle</title>
</head>
<body>
<h1>Yeni Randevu Ekle</h1>
<form method="post">
    Hayvan: 
    <select name="hayvan_id" required>
        <?php while ($hayvan = $stmtHayvanlar->fetch(PDO::FETCH_ASSOC)): ?>
            <option value="<?= $hayvan['HayvanID'] ?>"><?= $hayvan['Isim'] ?></option>
        <?php endwhile; ?>
    </select><br>
    Tarih: <input type="date" name="tarih" required><br>
    Veteriner: <input type="text" name="veteriner" required><br>
    Randevu Sebebi: <textarea name="randevu_sebebi"></textarea><br>
    <button type="submit">Ekle</button>
</form>
</body>
</html>
