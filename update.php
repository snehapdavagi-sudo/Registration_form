<?php
include 'db.php';
$id = $_GET['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  function uploadFile($field, $dir, $oldFile = null) {
    if (!empty($_FILES[$field]['name'])) {
      $name = time() . '_' . basename($_FILES[$field]['name']);
      move_uploaded_file($_FILES[$field]['tmp_name'], $dir . $name);
      if ($oldFile && file_exists($dir . $oldFile)) unlink($dir . $oldFile);
      return $name;
    }
    return $oldFile;
  }

  $uploadDir = "uploads/";
  $id = $_POST['id'];
  $full_name = $_POST['full_name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $gender = $_POST['gender'];
  $fav_color = $_POST['fav_color'];
  $rating = $_POST['rating'];
  $notes = $_POST['notes'];

  $profile_image = uploadFile('profile_image', $uploadDir, $_POST['old_image']);
  $resume_file = uploadFile('resume_file', $uploadDir, $_POST['old_resume']);

  $sql = "UPDATE registrations SET full_name=?, email=?, phone=?, gender=?, fav_color=?, rating=?, notes=?, profile_image=?, resume_file=? WHERE id=?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param('sssssisisi', $full_name, $email, $phone, $gender, $fav_color, $rating, $notes, $profile_image, $resume_file, $id);

  if ($stmt->execute()) {
    echo "<script>alert('Record updated successfully!'); window.location='display.php';</script>";
  } else {
    echo "Error updating record: " . $stmt->error;
  }
  exit;
}

$res = $conn->query("SELECT * FROM registrations WHERE id=$id");
$row = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Record</title>
<link rel="stylesheet" href="style.css">
<script src="script.js"></script>
</head>
<body>
<div class="container">
<h2>Edit Record ID <?= $row['id'] ?></h2>
<form action="update.php" method="POST" enctype="multipart/form-data">
  <input type="hidden" name="id" value="<?= $row['id'] ?>">
  <input type="hidden" name="old_image" value="<?= $row['profile_image'] ?>">
  <input type="hidden" name="old_resume" value="<?= $row['resume_file'] ?>">

  <label>Full Name: <input type="text" name="full_name" value="<?= htmlspecialchars($row['full_name']) ?>"></label>
  <label>Email: <input type="email" name="email" value="<?= $row['email'] ?>"></label>
  <label>Phone: <input type="tel" name="phone" value="<?= $row['phone'] ?>"></label>

  <label>Gender:
    <input type="radio" name="gender" value="Male" <?= $row['gender']=="Male"?"checked":"" ?>> Male
    <input type="radio" name="gender" value="Female" <?= $row['gender']=="Female"?"checked":"" ?>> Female
    <input type="radio" name="gender" value="Other" <?= $row['gender']=="Other"?"checked":"" ?>> Other
  </label>

  <label>Favorite Color: <input type="color" name="fav_color" value="<?= $row['fav_color'] ?>"></label>
  <label>Rating: <input type="range" name="rating" min="0" max="10" value="<?= $row['rating'] ?>"></label>

  <label>Profile Image:
    <?php if ($row['profile_image']): ?><img src="uploads/<?= $row['profile_image'] ?>" width="60"><?php endif; ?>
    <input type="file" name="profile_image">
  </label>

  <label>Resume File:
    <?php if ($row['resume_file']): ?><a href="uploads/<?= $row['resume_file'] ?>" target="_blank">Download</a><?php endif; ?>
    <input type="file" name="resume_file">
  </label>

  <label>Notes:<br><textarea name="notes"><?= htmlspecialchars($row['notes']) ?></textarea></label>
  <input type="submit" value="Update Record">
</form>
</div>
</body>
</html>
