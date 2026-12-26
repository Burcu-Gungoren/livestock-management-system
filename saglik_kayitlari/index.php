<?php
include '../includes/db_connect.php';

$sql = "SELECT SK.KayitID, H.Isim AS HayvanIsim, SK.MuayeneTarihi, SK.YapilanIslemler, SK.Sonuc
        FROM SaglikKayitlari SK
        INNER JOIN Hayvanlar H ON SK.HayvanID = H.HayvanID";
$stmt = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<style>
h1 {
font-family: 'Roboto', sans-serif;
color: #04AA6D;
}
#table {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#table td, #table th {
  border: 1px solid #ddd;
  padding: 8px;
}

#table tr:nth-child(even){background-color: #f2f2f2;}

#table tr:hover {background-color: #ddd;}

#table th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #04AA6D;
  color: white;
}
</style>
    <title>Sağlık Kayıtları</title>
</head>
<body>
<h1>Sağlık Kayıtları Listesi</h1>
<a href="ekle.php">Yeni Kayıt Ekle</a>
<table border="1" id="table">
    <tr>
        <th>Kayıt ID</th>
        <th>Hayvan Adı</th>
        <th>Muayene Tarihi</th>
        <th>Yapılan İşlemler</th>
        <th>Sonuç</th>
        <th>İşlemler</th>
    </tr>
    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><?= $row['KayitID'] ?></td>
            <td><?= $row['HayvanIsim'] ?></td>
            <td><?= $row['MuayeneTarihi'] ?></td>
            <td><?= $row['YapilanIslemler'] ?></td>
            <td><?= $row['Sonuc'] ?></td>
            <td>
                <a href="duzenle.php?id=<?= $row['KayitID'] ?>">Düzenle</a>
                <a href="sil.php?id=<?= $row['KayitID'] ?>">Sil</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
