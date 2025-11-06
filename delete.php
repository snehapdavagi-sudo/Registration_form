<?php
include 'db.php';
$id = $_GET['id'] ?? null;
if ($id) {
  $res = $conn->query("SELECT profile_image,resume_file FROM registrations WHERE id=$id");
  $row = $res->fetch_assoc();
  if ($row) {
    if ($row['profile_image'] && file_exists("uploads/".$row['profile_image'])) unlink("uploads/".$row['profile_image']);
    if ($row['resume_file'] && file_exists("uploads/".$row['resume_file'])) unlink("uploads/".$row['resume_file']);
  }
  $conn->query("DELETE FROM registrations WHERE id=$id");
}
header("Location: display.php");
exit;
?>
