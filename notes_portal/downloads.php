<?php
include "db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid download request.");
}

$id = (int) $_GET['id'];

$result = mysqli_query($conn, "SELECT file_name, title FROM notes WHERE id = $id");

if (mysqli_num_rows($result) == 0) {
    die("File not found.");
}

$row = mysqli_fetch_assoc($result);
$file_path = "uploads/" . $row['file_name'];

if (!file_exists($file_path)) {
    die("File not found on server.");
}

$safe_name = $row['title'] ? preg_replace('/[^a-zA-Z0-9._-]/', '_', $row['title']) . '.' . pathinfo($row['file_name'], PATHINFO_EXTENSION) : $row['file_name'];

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $safe_name . '"');
header('Content-Length: ' . filesize($file_path));
header('Cache-Control: must-revalidate');
header('Pragma: public');

readfile($file_path);
exit;
?>
