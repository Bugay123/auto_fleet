<?php
include 'db_connect.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $mysqli->prepare("DELETE FROM vehicles WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

$mysqli->close();
header("Location: index.php");
exit;
?>
