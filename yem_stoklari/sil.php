<?php

include '../includes/db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM YemStoklari WHERE StokID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);

    header("Location: /yem_stoklari/index.php");
}

?>