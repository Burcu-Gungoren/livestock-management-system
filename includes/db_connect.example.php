<?php

// Database configuration
$serverName = "localhost";
$database = "HayvancilikYonetim";

try {
    $conn = new PDO(
        "sqlsrv:Server=$serverName;Database=$database",
        null,
        null
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Database connection failed.");
}
