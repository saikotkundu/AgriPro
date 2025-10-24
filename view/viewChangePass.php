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
    <title>Change Password - AgriPro</title>
    <link rel="stylesheet" href="../asset/CSS/viewChangePass.css" />
    <link rel="stylesheet" href="../asset/CSS/navigation.css" />
    <script src="../asset/JS/changePass.js"></script>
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
    
    <div class="page-content">
        <form id="change-pass" method="post" action="../controller/changePass.php">
            <table class="password-table">
                <tr>
                    <th colspan="2">Change Password</th>
                </tr>
                <tr>
                    <td><label for="current-password">Current Password:</label></td>
                    <td>
                        <input type="password" id="current-password" name="current-password" placeholder="Enter current password" onkeyup="validateCurrentPass()" />
                        <span id="currentPassMessage"></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="new-password">New Password:</label></td>
                    <td>
                        <input type="password" id="new-password" name="new-password" placeholder="Enter new password" onkeyup="validateNewPass()" />
                        <span id="newPassMessage"></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="confirm-password">Confirm New Password:</label></td>
                    <td>
                        <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm new password" onkeyup="validateConfirmPass()" />
                        <span id="confirmPassMessage"></span>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <button type="submit" name="submit" onclick="ajaxUpdatePass()">Change Password</button>
                    </td>
                </tr>
            </table>
        </form>
    </div>

</body>
</html>
