<?php
include 'db.php';
$result = $conn->query("SELECT * FROM registrations ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Registrations</title>
<link rel="stylesheet" href="style.css">
<script src="script.js"></script>

<script>
function confirmDelete(id) {
  if (confirm("Are you sure you want to delete this record?")) {
    window.location = "delete.php?id=" + id;
  }
}
</script>

<style>
/* Layout */
body {
  font-family: Arial, sans-serif;
  background: #f5f5f5;
}
.container {
  width: 90%;
  margin: 40px auto;
  background: #fff;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 0 12px rgba(0,0,0,0.2);
}

/* Scrollable table */
.table-wrapper {
  overflow-x: auto;
  margin-top: 20px;
}

/* Table styling */
table {
  width: 100%;
  border-collapse: collapse;
  min-width: 1200px;
}

th, td {
  padding: 8px 10px;
  border: 1px solid #ccc;
  text-align: left;
  vertical-align: top;
  white-space: nowrap;
}

th {
  background-color: #2563eb;
  color: #fff;
  font-weight: bold;
}

tr:nth-child(even) {
  background-color: #f8f8f8;
}

img {
  border-radius: 5px;
}

a {
  color: #2563eb;
  text-decoration: none;
}

a:hover {
  text-decoration: underline;
}

td a {
  color: #1a73e8;
}

td a:hover {
  color: #0b5ed7;
}

@media (max-width: 768px) {
  th, td {
    font-size: 12px;
    padding: 5px;
  }
  table {
    min-width: 800px;
  }
}
</style>
</head>

<body>
<div class="container">
  <h1>All Submitted Records</h1>
  <a href="index.html">+ Add New Record</a>

  <div class="table-wrapper">
    <table>
      <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Password</th>
        <th>Email</th>
        <th>Age</th>
        <th>Phone</th>
        <th>Website</th>
        <th>Search Key</th>
        <th>Date of Birth</th>
        <th>Birth Time</th>
        <th>Appointment Date/Time</th>
        <th>Month</th>
        <th>Week</th>
        <th>Favorite Color</th>
        <th>Agreed Terms</th>
        <th>Gender</th>
        <th>Rating</th>
        <th>Profile Image</th>
        <th>Resume File</th>
        <th>Notes</th>
        <th>Hidden Token</th>
        <th>Created At</th>
        <th>Action</th>
      </tr>

      <?php while($r = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= htmlspecialchars($r['full_name']) ?></td>
        <!-- Password masked -->
        <td>********</td>

        <!-- Clickable Email -->
        <td>
          <?php if (!empty($r['email'])): ?>
            <a href="mailto:<?= htmlspecialchars($r['email']) ?>">
              <?= htmlspecialchars($r['email']) ?>
            </a>
          <?php else: ?>
            <span>No Email</span>
          <?php endif; ?>
        </td>

        <td><?= htmlspecialchars($r['age']) ?></td>
        <td><?= htmlspecialchars($r['phone']) ?></td>

        <!-- Clickable Website -->
        <td>
          <?php if (!empty($r['website'])): ?>
            <a href="<?= htmlspecialchars($r['website']) ?>" target="_blank">
              <?= htmlspecialchars($r['website']) ?>
            </a>
          <?php else: ?>
            <span>No Website</span>
          <?php endif; ?>
        </td>

        <td><?= htmlspecialchars($r['search_key']) ?></td>
        <td><?= htmlspecialchars($r['birth_date']) ?></td>
        <td><?= htmlspecialchars($r['birth_time']) ?></td>
        <td><?= htmlspecialchars($r['appointment_datetime']) ?></td>
        <td><?= htmlspecialchars($r['birth_month']) ?></td>
        <td><?= htmlspecialchars($r['birth_week']) ?></td>

        <td>
          <div style="width:40px;height:20px;background:<?= htmlspecialchars($r['fav_color']) ?>;border:1px solid #ccc;"></div>
        </td>

        <td><?= $r['agree_terms'] ? "Yes" : "No" ?></td>
        <td><?= htmlspecialchars($r['gender']) ?></td>
        <td><?= htmlspecialchars($r['rating']) ?></td>

        <!-- Profile image -->
        <td>
          <?php if ($r['profile_image']): ?>
            <img src="uploads/<?= htmlspecialchars($r['profile_image']) ?>" width="60" alt="Profile">
          <?php else: ?>
            <span>No Image</span>
          <?php endif; ?>
        </td>

        <!-- Resume download -->
        <td>
          <?php if ($r['resume_file']): ?>
            <a href="uploads/<?= htmlspecialchars($r['resume_file']) ?>" target="_blank">Download</a>
          <?php else: ?>
            <span>No File</span>
          <?php endif; ?>
        </td>

        <td><?= nl2br(htmlspecialchars($r['notes'])) ?></td>
        <td><?= htmlspecialchars($r['hidden_token']) ?></td>
        <td><?= htmlspecialchars($r['created_at']) ?></td>

        <!-- Action buttons -->
        <td>
          <a href="update.php?id=<?= $r['id'] ?>">Edit</a> |
          <a href="#" onclick="confirmDelete(<?= $r['id'] ?>)">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>
</body>
</html>
