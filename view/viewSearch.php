<?php
session_start();
require_once('../model/userModel.php');

// Redirect to login if the user is not logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
  header('location: login.php');
  exit;
}

// Initialize $users as an empty array
$users = [];

// Handle search if a query is provided
if (isset($_GET['search'])) {
    $query = trim($_GET['search']);
    if ($query !== '') {
        $users = searchUser($query); // Search within authors
    } else {
        $users = fetchAllUser(); // Fetch all user if query is empty
    }
} else {
    $users = fetchAllUser(); // Default: Fetch all user
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Search</title>
    <link rel="stylesheet" href="../asset/CSS/viewSearch.css">
    <link rel="stylesheet" href="../asset/CSS/navigation.css" />
</head>

<body>
    <!-- ✅ Include the navigation bar -->
    <nav class="nav-container">
        <a href="../index.php" class="nav-logo">🌱 AgriPro</a>
        <div class="nav-links">
            <a href="../index.php" class="nav-link home">🏠 Home</a>
            <a href="viewProfile.php" class="nav-link back">← Back to Profile</a>
            <a href="../controller/logout.php" class="nav-link">🚪 Logout</a>
        </div>
    </nav>

    <div class="page-content">
        <div class="content">
            <h2>Search People</h2>

            <form method="get" action="searchResult.php">
                <input id="search-bar" type="text" name="search" placeholder="Search by name or email"
                    oninput="searchuser()">
                <input id="search-btn" type="submit" value="Search">
            </form>

            <table id="authorTable">
                <tr>
                    <th>User Type</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>

                <?php if (!empty($users)) { ?>
                    <?php foreach ($users as $user) { ?>
                        <tr>
                            <td><?= htmlspecialchars($user['utype']) ?></td>
                            <td><?= htmlspecialchars($user['username']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td>
                                <a href="searchProfile.php?id=<?= htmlspecialchars($user['id']) ?>">View Information</a>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="4">No users found!</td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>

    <script src="../asset/JS/search.js"></script>
</body>


</html>