<?php

include '../includes/db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM Hayvanlar WHERE HayvanID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);

    header("Location: /hayvanlar/index.php");
}

?>