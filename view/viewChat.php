<?php
session_start();
require_once('../model/userModel.php');

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('location: login.php');
    exit;
}

$user = getUser($_SESSION['id']);
if (!$user) {
    header('location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real-Time Chat - AgriPro</title>
    <link rel="stylesheet" href="../asset/CSS/chat.css">
</head>

<body>
    <div class="chat-header">
        <h1 class="chat-title">💬 AgriPro Chat</h1>
        <div class="nav-links">
            <a href="../index.php">🏠 Home</a>
            <a href="viewProfile.php?id=<?= $user['id']; ?>">👤 Profile</a>
            <a href="../controller/logout.php">🚪 Logout</a>
        </div>
    </div>

    <div class="chat-container">
        <div class="chat-messages" id="chat-messages">
            <!-- Messages will be loaded here -->
        </div>

        <div class="typing-indicator" id="typing-indicator">
            Someone is typing...
        </div>

        <div class="chat-input-container">
            <input type="text" id="message-input" class="chat-input" placeholder="Type your message here..."
                autocomplete="off">
            <button id="send-button" class="send-btn">Send</button>
        </div>
    </div>

    <script>
        // Set current user ID for JavaScript
        window.currentUserId = <?= $user['id']; ?>;
    </script>
    <script src="../asset/JS/chat.js"></script>
</body>

</html>