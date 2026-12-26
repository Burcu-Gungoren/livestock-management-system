<?php 

include '../includes/db_connect.php';

if (isset($_GET['id'])) 
{
    $id = $_GET['id'];
    $sql = "SELECT * FROM Ciftlikler WHERE CiftlikID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    $ciftlik = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$ciftlik) 
    {
       die("Çiftlik bulunamadı.");
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') 
{
    $id = $_POST['id'];
    $lokasyon = $_POST['lokasyon'];
    $calisanlar = $_POST['calisanlar'];

    $sql = "UPDATE Ciftlikler SET Lokasyon = ?, Calisanlar = ? WHERE CiftlikID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$lokasyon, $calisanlar, $id]);

    header("Location: /ciftlikler/index.php");
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Çiftlik Düzenle</title>
</head>
<body>
    <h1>Çiftlik Düzenle</h1>
    <form method="post">
        <input type="hidden" name="id" value="<?= $ciftlik['CiftlikID'] ?>">
        Lokasyon: <input type="text" name="lokasyon" value="<?= $ciftlik['Lokasyon'] ?>" required><br>
        Çalışanlar: <input type="text" name="calisanlar" value="<?= $ciftlik['Calisanlar'] ?>" required><br>
       
        <button type="submit">Güncelle</button>
    </form>
</body>
</html>