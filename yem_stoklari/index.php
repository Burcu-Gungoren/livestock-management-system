<?php
include '../includes/db_connect.php';

$sql = "SELECT * FROM YemStoklari";

$stmt = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
    <title>Yem Stokları</title>
</head>
<body>
    <h1>Yem Stokları Listesi</h1>

    <a href="ekle.php">Yeni Stok Ekle</a>

    <table border="1" id="table">
        <tr>
            <th>Stok ID</th>
            <th>Yem Türü</th>
            <th>Miktar</th>
            <th>Tedarikçi</th>
            <th>İşlemler</th>
        </tr>

        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?> <!-- PDO kullanarak her satırı döngü ile çekiyoruz. -->
            <tr>
            <td><?= $row['StokID'] ?></td>
            <td><?= $row['YemTuru'] ?></td>
            <td><?= $row['Miktar'] ?></td>
            <td><?= $row['Tedarikci'] ?></td>
            <td>
                <a href="duzenle.php?id=<?= $row['StokID'] ?>">Düzenle</a>
                <a href="sil.php?id=<?= $row['StokID'] ?>">Sil</a>
            </td>
            </tr>
            <?php endwhile ?>
    </table>
    
</body>
</html>