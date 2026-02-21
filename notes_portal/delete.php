<?php
include "db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$result = mysqli_query($conn, "SELECT file_name FROM notes WHERE id = $id");

if (mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit;
}

$row = mysqli_fetch_assoc($result);
$file_path = "uploads/" . $row['file_name'];

mysqli_query($conn, "DELETE FROM notes WHERE id = $id");

if (file_exists($file_path)) {
    unlink($file_path);
}

header("Location: index.php?msg=deleted");
exit;
?>
