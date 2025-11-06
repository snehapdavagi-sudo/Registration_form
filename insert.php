<?php
include 'db.php';

function uploadFile($field, $dir) {
  if (!empty($_FILES[$field]['name'])) {
    // Ensure upload directory exists
    if (!file_exists($dir)) {
      mkdir($dir, 0777, true);
    }
    // Generate a safe unique filename
    $name = time() . '_' . basename($_FILES[$field]['name']);
    $targetPath = $dir . $name;
    // Move the uploaded file
    if (move_uploaded_file($_FILES[$field]['tmp_name'], $targetPath)) {
      return $name; // return just filename (not full path)
    }
  }
  return null;
}

// ✅ FIXED: Always point to absolute path of the 'uploads' folder
$uploadDir = __DIR__ . "/uploads/";

$full_name = $_POST['full_name'] ?? '';
$password_hash = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);
$email = $_POST['email'] ?? '';
$age = $_POST['age'] ?? null;
$phone = $_POST['phone'] ?? '';
$website = $_POST['website'] ?? '';
$search_key = $_POST['search_key'] ?? '';
$birth_date = $_POST['birth_date'] ?? null;
$birth_time = $_POST['birth_time'] ?? null;
$appointment_datetime = $_POST['appointment_datetime'] ?? null;
$birth_month = $_POST['birth_month'] ?? null;
$birth_week = $_POST['birth_week'] ?? null;
$fav_color = $_POST['fav_color'] ?? null;
$agree_terms = isset($_POST['agree_terms']) ? 1 : 0;
$gender = $_POST['gender'] ?? '';
$rating = $_POST['rating'] ?? 0;
$notes = $_POST['notes'] ?? '';
$hidden_token = $_POST['hidden_token'] ?? '';

$profile_image = uploadFile('profile_image', $uploadDir);
$resume_file = uploadFile('resume_file', $uploadDir);

$sql = "INSERT INTO registrations (
  full_name,
  password_hash,
  email,
  age,
  phone,
  website,
  search_key,
  birth_date,
  birth_time,
  appointment_datetime,
  birth_month,
  birth_week,
  fav_color,
  agree_terms,
  gender,
  rating,
  profile_image,
  resume_file,
  notes,
  hidden_token
) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
  die('Prepare failed: ' . $conn->error);
}

$stmt->bind_param(
  'sssissssssssiissssss',
  $full_name,
  $password_hash,
  $email,
  $age,
  $phone,
  $website,
  $search_key,
  $birth_date,
  $birth_time,
  $appointment_datetime,
  $birth_month,
  $birth_week,
  $fav_color,
  $agree_terms,
  $gender,
  $rating,
  $profile_image,
  $resume_file,
  $notes,
  $hidden_token
);

if ($stmt->execute()) {
  echo "<script>alert('Record added successfully!'); window.location='display.php';</script>";
} else {
  echo 'Error executing query: ' . $stmt->error;
}
?>
