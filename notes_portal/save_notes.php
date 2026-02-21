<?php
include "db.php";

if (!isset($_POST['upload'])) {
    header("Location: upload.php");
    exit;
}

$subject = trim($_POST['subject']);
$title   = trim($_POST['title']);

if (empty($subject) || empty($title)) {
    header("Location: upload.php?error=" . urlencode("Subject and Title are required."));
    exit;
}

$allowed_ext = ['pdf', 'doc', 'docx'];
$max_size    = 5 * 1024 * 1024;

if (!isset($_FILES['notes']) || $_FILES['notes']['error'] != UPLOAD_ERR_OK) {
    header("Location: upload.php?error=" . urlencode("Please select a valid file to upload."));
    exit;
}

$file_name = $_FILES['notes']['name'];
$tmp_name  = $_FILES['notes']['tmp_name'];
$file_size = $_FILES['notes']['size'];
$file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

if (!in_array($file_ext, $allowed_ext)) {
    header("Location: upload.php?error=" . urlencode("Only PDF and DOC/DOCX files are allowed."));
    exit;
}

if ($file_size > $max_size) {
    header("Location: upload.php?error=" . urlencode("File size must be less than 5MB."));
    exit;
}

$new_file_name = time() . "_" . preg_replace('/[^a-zA-Z0-9._-]/', '', $file_name);
$upload_path   = "uploads/" . $new_file_name;

if (move_uploaded_file($tmp_name, $upload_path)) {
    $stmt = mysqli_prepare($conn, "INSERT INTO notes(subject, title, file_name, upload_date) VALUES(?, ?, ?, CURDATE())");
    mysqli_stmt_bind_param($stmt, "sss", $subject, $title, $new_file_name);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?msg=success");
        exit;
    } else {
        unlink($upload_path);
        header("Location: upload.php?error=" . urlencode("Failed to save to database. Try again."));
        exit;
    }
} else {
    header("Location: upload.php?error=" . urlencode("Failed to upload file. Check folder permissions."));
    exit;
}
?>
