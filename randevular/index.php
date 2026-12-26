<?php
include '../includes/db_connect.php';

$sql = "SELECT r.RandevuID, r.Tarih, r.Veteriner, r.RandevuSebebi, h.Isim AS HayvanIsim
        FROM Randevular r
        INNER JOIN Hayvanlar h ON r.HayvanID = h.HayvanID";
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
    <title>Randevular</title>
</head>
<body>
<h1>Randevular Listesi</h1>
<a href="ekle.php">Yeni Randevu Ekle</a>
<table border="1" id="table">
    <tr>
        <th>Randevu ID</th>
        <th>Hayvan İsim</th>
        <th>Tarih</th>
        <th>Veteriner</th>
        <th>Randevu Sebebi</th>
        <th>İşlemler</th>
    </tr>
    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><?= $row['RandevuID'] ?></td>
            <td><?= $row['HayvanIsim'] ?></td>
            <td><?= $row['Tarih'] ?></td>
            <td><?= $row['Veteriner'] ?></td>
            <td><?= $row['RandevuSebebi'] ?></td>
            <td>
                <a href="duzenle.php?id=<?= $row['RandevuID'] ?>">Düzenle</a>
                <a href="sil.php?id=<?= $row['RandevuID'] ?>">Sil</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
