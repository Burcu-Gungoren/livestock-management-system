<?php
// Veritabanı bağlantısını içeren dosyayı projeye dahil ediyoruz.
include '../includes/db_connect.php';

// Çalışanlar tablosundaki tüm verileri seçmek için SQL sorgusu yazıyoruz.
$sql = "SELECT * FROM Calisanlar";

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
    <title>Çalışanlar</title>
</head>
<body>
    <h1>Çalışanlar Listesi</h1> <!-- Sayfa başlığı olarak "Çalışanlar Listesi" yazıyoruz. -->

    <a href="ekle.php">Yeni Çalışan Ekle</a> <!-- Yeni Çalışan eklemek için bir bağlantı oluşturuyoruz. -->

    <!-- Çalışanlar bilgilerini göstermek için bir tablo oluşturuyoruz. -->
    <table border="1" id="table">
        <tr>
        <!-- Tablo başlıklarını tanımlıyoruz. -->
            <th>Çalışan ID</th>
            <th>İsim Soyisim</th>
            <th>Görevi</th>
            <th>İletişim Bilgileri</th>
            <th>İşlemler</th>
        </tr>

        <!-- Veritabanından çekilen her bir satırı tabloya ekliyoruz. -->
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?> <!-- PDO kullanarak her satırı döngü ile çekiyoruz. -->
            <tr>
            <!-- Tablo hücrelerine veritabanından gelen değerleri yazdırıyoruz. -->
                <td><?= $row['CalisanID'] ?></td>
                <td><?= $row['Isim'] ?></td>
                <td><?= $row['Gorev'] ?></td>
                <td><?= $row['IletisimBilgileri'] ?></td>
            
                <td>
                    <!-- Çalışan düzenleme ve silme bağlantısı oluşturuyoruz. -->
                    <a href="duzenle.php?id=<?= $row['CalisanID'] ?>">Düzenle</a>
                    <a href="sil.php?id=<?= $row['CalisanID'] ?>">Sil</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

</body>
</html>