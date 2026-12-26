<?php
include '../includes/db_connect.php';

$sql = "SELECT S.SatisID, U.UrunTuru AS UrunUrunTuru, S.Tarih, S.Fiyat
        FROM Satislar S
        INNER JOIN Urunler U ON S.UrunID = U.UrunID";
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
    <title>Satışlar</title>
</head>
<body>
<h1>Satışlar Listesi</h1>
<a href="ekle.php">Yeni Kayıt Ekle</a>
<table border="1" id="table">
    <tr>
        <th>Satış ID</th>
        <th>Ürün Adı</th>
        <th>Satış Tarihi</th>
        <th>Fiyat (₺)</th>
        <th>İşlemler</th>
    </tr>
    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><?= $row['SatisID'] ?></td>
            <td><?= $row['UrunUrunTuru'] ?></td>
            <td><?= $row['Tarih'] ?></td>
            <td><?= $row['Fiyat'] ?></td>
            <td>
                <a href="duzenle.php?id=<?= $row['SatisID'] ?>">Düzenle</a>
                <a href="sil.php?id=<?= $row['SatisID'] ?>">Sil</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
