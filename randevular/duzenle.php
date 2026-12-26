<?php
include '../includes/db_connect.php';

$sqlHayvanlar = "SELECT HayvanID, Isim FROM Hayvanlar";
$stmtHayvanlar = $conn->query($sqlHayvanlar);

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM Randevular WHERE RandevuID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    $randevu = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$randevu) {
        die("Randevu bulunamadı.");
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $hayvanID = $_POST['hayvan_id'];
    $tarih = $_POST['tarih'];
    $veteriner = $_POST['veteriner'];
    $randevuSebebi = $_POST['randevu_sebebi'];

    $sql = "UPDATE Randevular SET HayvanID = ?, Tarih = ?, Veteriner = ?, RandevuSebebi = ? WHERE RandevuID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$hayvanID, $tarih, $veteriner, $randevuSebebi, $id]);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Randevu Düzenle</title>
</head>
<body>
<h1>Randevu Düzenle</h1>
<form method="post">
    <input type="hidden" name="id" value="<?= $randevu['RandevuID'] ?>">
    Hayvan: 
    <select name="hayvan_id" required>
        <?php while ($hayvan = $stmtHayvanlar->fetch(PDO::FETCH_ASSOC)): ?>
            <option value="<?= $hayvan['HayvanID'] ?>" <?= $randevu['HayvanID'] == $hayvan['HayvanID'] ? 'selected' : '' ?>>
                <?= $hayvan['Isim'] ?>
            </option>
        <?php endwhile; ?>
    </select><br>
    Tarih: <input type="date" name="tarih" value="<?= $randevu['Tarih'] ?>" required><br>
    Veteriner: <input type="text" name="veteriner" value="<?= $randevu['Veteriner'] ?>" required><br>
    Randevu Sebebi: <textarea name="randevu_sebebi"><?= $randevu['RandevuSebebi'] ?></textarea><br>
    <button type="submit">Güncelle</button>
</form>
</body>
</html>
