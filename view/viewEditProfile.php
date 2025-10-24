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
    <title>Edit Profile - AgriPro</title>
    <link rel="stylesheet" href="../asset/CSS/navigation.css" />
    <link rel="stylesheet" href="../asset/CSS/viewEditProfile.css" />
    <script src="../asset/JS/editProfile.js"></script>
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
        <div class="edit-profile-container">
            <table width="100%" cellpadding="0" cellspacing="0"
                style="width: 100% !important; min-width: 100% !important;">
                <thead>
                    <tr>
                        <th colspan="2">✏️ Edit Profile</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="2" align="center">
                            <img src="<?= '../asset/' . htmlspecialchars($users['image']); ?>" alt="Profile Picture"
                                width="150" height="150" />
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Name:</strong></td>
                        <td>
                            <input type="text" id="name" value="<?= htmlspecialchars($users['username']); ?>"
                                onkeyup="validateName()" placeholder="Enter your full name" />
                            <span id="nameMessage" class="message"></span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Email:</strong></td>
                        <td>
                            <input type="email" id="email" value="<?= htmlspecialchars($users['email']); ?>"
                                onkeyup="validateEmail()" placeholder="Enter your email address" />
                            <span id="emailMessage" class="message"></span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Phone Number:</strong></td>
                        <td>
                            <input type="text" id="phone" value="<?= htmlspecialchars($users['phone']); ?>"
                                onkeyup="validatePhone()" placeholder="Enter your phone number" />
                            <span id="phoneMessage" class="message"></span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Gender:</strong></td>
                        <td>
                            <select id="gender">
                                <option value="MALE" <?= $users['gender'] == 'MALE' ? 'selected' : ''; ?>>Male</option>
                                <option value="FEMALE" <?= $users['gender'] == 'FEMALE' ? 'selected' : ''; ?>>Female
                                </option>
                                <option value="OTHERS" <?= $users['gender'] == 'OTHERS' ? 'selected' : ''; ?>>Others
                                </option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Date of Birth:</strong></td>
                        <td>
                            <input type="date" id="dob" value="<?= htmlspecialchars($users['dob']); ?>" />
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" align="center">
                            <button onclick="ajaxUpdate()">💾 Save Changes</button>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div id="message"></div>
        </div>
    </div>
</body>

</html>