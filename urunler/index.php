<?php
// Veritabanı bağlantısını içeren dosyayı projeye dahil ediyoruz.
include '../includes/db_connect.php';

// Ürünler tablosundaki tüm verileri seçmek için SQL sorgusu yazıyoruz.
$sql = "SELECT * FROM Urunler";

// Veritabanı bağlantısı üzerinden sorguyu çalıştırıyoruz.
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
    <title>Ürünler</title>
 
</head>
<body>
    <h1>Ürünler Listesi</h1> <!-- Sayfa başlığı olarak "Ürünler Listesi" yazıyoruz. -->

    <a href="ekle.php">Yeni Ürün Ekle</a> <!-- Yeni ürün eklemek için bir bağlantı oluşturuyoruz. -->

    <!-- Ürünler bilgilerini göstermek için bir tablo oluşturuyoruz. -->
    <table border="1" id="table">
        <tr>
        <!-- Tablo başlıklarını tanımlıyoruz. -->
            <th>Ürün ID</th>
            <th>Ürün Türü</th>
            <th>Stok Miktarı</th>
            <th>İşlemler</th>
        </tr>

        <!-- Veritabanından çekilen her bir satırı tabloya ekliyoruz. -->
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?> <!-- PDO kullanarak her satırı döngü ile çekiyoruz. -->
            <tr>
            <!-- Tablo hücrelerine veritabanından gelen değerleri yazdırıyoruz. -->
                <td><?= $row['UrunID'] ?></td>
                <td><?= $row['UrunTuru'] ?></td>
                <td><?= $row['StokMiktari'] ?></td>
                <td>
                    <!-- Ürün düzenleme ve silme bağlantısı oluşturuyoruz. -->
                    <a href="duzenle.php?id=<?= $row['UrunID'] ?>">Düzenle</a>
                    <a href="sil.php?id=<?= $row['UrunID'] ?>">Sil</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

</body>
</html>