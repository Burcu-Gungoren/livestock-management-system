<?php 

include '../includes/db_connect.php';

if (isset($_GET['id'])) 
{
    $id = $_GET['id'];
    $sql = "SELECT * FROM Hayvanlar WHERE HayvanID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    $hayvan = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$hayvan) 
    {
       die("Hayvan bulunamadı.");
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') 
{
    $id = $_POST['id'];
    $tur = $_POST['tur'];
    $yas = $_POST['yas'];
    $isim = $_POST['isim'];
    $cinsiyet = $_POST['cinsiyet'];
    $saglikDurumu = $_POST['saglik_durumu'];

    $sql = "UPDATE Hayvanlar SET Tur = ?, Yas = ?, Isim = ?, Cinsiyet = ?, SaglikDurumu = ? WHERE HayvanID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$tur, $yas, $isim, $cinsiyet, $saglikDurumu, $id]);

    header("Location: /hayvanlar/index.php");
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hayvan Düzenle</title>
</head>
<body>
    <h1>Hayvan Düzenle</h1>
    <form method="post">
        <input type="hidden" name="id" value="<?= $hayvan['HayvanID'] ?>">
        Tür: <input type="text" name="tur" value="<?= $hayvan['Tur'] ?>" required><br>
        Yaş: <input type="number" name="yas" value="<?= $hayvan['Yas'] ?>" required><br>
        İsim: <input type="text" name="isim" value="<?= $hayvan['Isim'] ?>" required><br>
        Cinsiyet:
        <select name="cinsiyet" required>
            <option value="Erkek" <?= $hayvan['Cinsiyet'] == 'Erkek' ? 'selected' : '' ?>>Erkek</option>
            <option value="Dişi" <?= $hayvan['Cinsiyet'] == 'Dişi' ? 'selected' : '' ?>>Dişi</option>
        </select><br>
        Sağlık Durumu: <textarea name="saglik_durumu"><?= $hayvan['SaglikDurumu']?></textarea><br>

        <button type="submit">Güncelle</button>
    </form>
</body>
</html>