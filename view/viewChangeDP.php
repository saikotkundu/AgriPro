<?php
session_start();
require_once('../model/userModel.php');

// Redirect to login if the user is not logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
  header('location: login.php');
  exit;
}

// If an valid ID is provided, fetch the user and store the ID in the session for later use
if (isset($_REQUEST['id'])) {
  $users = getUser($_REQUEST['id']);
  $_SESSION['update_id'] = $_REQUEST['id'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Change Profile Picture</title>
  <link rel="stylesheet" href="../asset/CSS/viewChangeDP.css">
  <link rel="stylesheet" href="../asset/CSS/navigation.css">
</head>

<body>
  <nav class="nav-container">
    <a href="../index.php" class="nav-logo">🌱 AgriPro</a>
    <div class="nav-links">
      <a href="../index.php" class="nav-link home">🏠 Home</a>
      <a href="viewProfile.php" class="nav-link back">← Back to Profile</a>
      <a href="../controller/logout.php" class="nav-link">🚪 Logout</a>
    </div>
  </nav>

  <div class="card">
    <fieldset>
      <legend><strong>Change Profile Photo</strong></legend>
      <form method="post" action="../controller/changeDP.php" enctype="multipart/form-data">
        <img src="../asset/<?= htmlspecialchars($users['image']); ?>" alt="Profile Picture" width="150">
        <label for="profile-picture"><strong>Select New Profile Image:</strong></label><br>
        <input type="file" id="profile-picture" name="profile-picture" accept="image/*" required><br><br>
        <button type="submit" name="submit">Upload Image</button><br>
      </form>
    </fieldset>
  </div>
</body>

</html>