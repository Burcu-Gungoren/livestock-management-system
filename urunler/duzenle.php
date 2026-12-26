<?php 

include '../includes/db_connect.php';

if (isset($_GET['id'])) 
{
    $id = $_GET['id'];
    $sql = "SELECT * FROM Urunler WHERE UrunID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    $urun = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$urun) 
    {
       die("Ürün bulunamadı.");
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') 
{
    $id = $_POST['id'];
    $urunturu = $_POST['urun_turu'];
    $stok = $_POST['stok_miktari'];
   

    $sql = "UPDATE Urunler SET UrunTuru = ?, StokMiktari = ? WHERE UrunID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$urunturu, $stok, $id]);

    header("Location: /urunler/index.php");
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ürünleri Düzenle</title>
</head>
<body>
    <h1>Ürünleri Düzenle</h1>
    <form method="post">
        <input type="hidden" name="id" value="<?= $urun['UrunID'] ?>">
        Ürün Türü: <input type="text" name="urun_turu" value="<?= $urun['UrunTuru'] ?>" required><br>
        Stok Miktarı: <input type="number" name="stok_miktari" value="<?= $urun['StokMiktari'] ?>" required><br>

        <button type="submit">Güncelle</button>
    </form>
</body>
</html>