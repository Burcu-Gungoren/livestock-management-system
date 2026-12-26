<?php

include '../includes/db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM Ciftlikler WHERE CiftlikID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);

    header("Location: /ciftlikler/index.php");
}

?>