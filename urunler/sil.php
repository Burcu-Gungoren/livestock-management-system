<?php

include '../includes/db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM Urunler WHERE UrunID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);

    header("Location: /urunler/index.php");
}

?>