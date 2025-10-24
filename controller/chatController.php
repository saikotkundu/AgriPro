<?php
session_start();
require_once('../model/userModel.php');

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'send':
        sendMessage();
        break;
    case 'get':
        getMessages();
        break;
    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
        break;
}

function sendMessage() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'error' => 'Invalid request method']);
        return;
    }
    
    $message = trim($_POST['message'] ?? '');
    if (empty($message)) {
        echo json_encode(['success' => false, 'error' => 'Message cannot be empty']);
        return;
    }
    
    $userId = $_SESSION['id'];
    $user = getUser($userId);
    if (!$user) {
        echo json_encode(['success' => false, 'error' => 'User not found']);
        return;
    }
    
    $con = getConnection();
    $message = mysqli_real_escape_string($con, $message);
    $senderName = mysqli_real_escape_string($con, $user['username']);
    
    $sql = "INSERT INTO chat_messages (sender_id, sender_name, message, timestamp) 
            VALUES ('$userId', '$senderName', '$message', NOW())";
    
    if (mysqli_query($con, $sql)) {
        $messageId = mysqli_insert_id($con);
        $newMessage = [
            'id' => $messageId,
            'sender_id' => $userId,
            'sender_name' => $user['username'],
            'message' => $_POST['message'],
            'timestamp' => date('Y-m-d H:i:s')
        ];
        echo json_encode(['success' => true, 'message' => $newMessage]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to save message']);
    }
}

function getMessages() {
    $lastId = intval($_GET['last_id'] ?? 0);
    $con = getConnection();
    
    if ($lastId > 0) {
        // Get only new messages
        $sql = "SELECT * FROM chat_messages WHERE id > $lastId ORDER BY timestamp ASC";
    } else {
        // Get last 50 messages
        $sql = "SELECT * FROM chat_messages ORDER BY timestamp DESC LIMIT 50";
    }
    
    $result = mysqli_query($con, $sql);
    $messages = [];
    
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $messages[] = $row;
        }
        
        // Reverse order for new messages to maintain chronological order
        if ($lastId > 0) {
            $messages = array_reverse($messages);
        } else {
            $messages = array_reverse($messages);
        }
    }
    
    echo json_encode(['success' => true, 'messages' => $messages]);
}
?>
