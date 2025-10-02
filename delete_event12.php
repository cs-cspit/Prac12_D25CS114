<?php
include "db12.php";

if(!isset($_GET['id'])) {
    die("ID not specified!");
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("DELETE FROM events12 WHERE id=?");
$stmt->bind_param("i", $id);

if($stmt->execute()) {
    $stmt->close();
    header("Location: read_events12.php");
    exit;
} else {
    die("Failed to delete event!");
}
?>
