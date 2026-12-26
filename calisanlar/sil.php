<?php

include '../includes/db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM Calisanlar WHERE CalisanID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);

    header("Location: /calisanlar/index.php");
}

?>