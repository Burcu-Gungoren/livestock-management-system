<?php 

include '../includes/db_connect.php';

if (isset($_GET['id'])) 
{
    $id = $_GET['id'];
    $sql = "SELECT * FROM Calisanlar WHERE CalisanID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    $calisan = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$calisan) 
    {
       die("Çalışan bulunamadı.");
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') 
{
    $id = $_POST['id'];
    $isim = $_POST['isim'];
    $gorev = $_POST['gorev'];
    $iletisimBilgileri = $_POST['iletisim_bilgileri'];
  
    $sql = "UPDATE Calisanlar SET Isim = ?, Gorev = ?, IletisimBilgileri = ? WHERE CalisanID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$isim, $gorev, $iletisimBilgileri, $id]);

    header("Location: /calisanlar/index.php");
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Çalışan Düzenle</title>
</head>
<body>
    <h1>Çalışan Düzenle</h1>
    <form method="post">
        <input type="hidden" name="id" value="<?= $calisan['CalisanID'] ?>">
        İsim Soyisim: <input type="text" name="isim" value="<?= $calisan['Isim'] ?>" required><br>
        Görev: <input type="text" name="gorev" value="<?= $calisan['Gorev'] ?>" required><br>
        İletişim Bilgileri: <input type="text" name="iletisim_bilgileri" value="<?= $calisan['IletisimBilgileri'] ?>" required><br>
      
        <button type="submit">Güncelle</button>
    </form>
</body>
</html>