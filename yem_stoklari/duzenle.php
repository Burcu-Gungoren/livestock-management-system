<?php 

include '../includes/db_connect.php';

if (isset($_GET['id'])) 
{
    $id = $_GET['id'];
    $sql = "SELECT * FROM YemStoklari WHERE StokID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    $yem = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$yem) 
    {
       die("Yem tipi bulunamadı.");
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') 
{
    $id = $_POST['id'];
    $yemturu = $_POST['yem_turu'];
    $miktar = $_POST['miktar'];
    $tedarikci = $_POST['tedarikci'];

    $sql = "UPDATE YemStoklari SET YemTuru = ?, Miktar = ?, Tedarikci = ? WHERE StokID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$yemturu, $miktar, $tedarikci, $id]);

    header("Location: /yem_stoklari/index.php");
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Düzenle</title>
</head>
<body>
    <h1>Stok Düzenle</h1>
    <form method="post">
        <input type="hidden" name="id" value="<?= $yem['StokID'] ?>">
        Yem Türü: <input type="text" name="yem_turu" value="<?= $yem['YemTuru'] ?>" required><br>
        Miktar: <input type="number" name="miktar" value="<?= $yem['Miktar'] ?>" required><br>
        Tedarikçi: <input type="text" name="tedarikci" value="<?= $yem['Tedarikci'] ?>" required><br>
       
        <button type="submit">Güncelle</button>
    </form>
</body>
</html>