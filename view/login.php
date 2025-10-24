<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AgriPro</title>
    <link rel="stylesheet" href="../asset/CSS/login.css">
</head>
<body>
    <a href="../index.php" class="home-link">🏠 Home</a>
    
    <div class="login-container">
        <div class="login-header">
            <h1>🌱 AgriPro</h1>
            <p>Welcome back! Please login to continue.</p>
        </div>
        
        <form method="post" action="../controller/loginCheck.php" enctype="" class="login-form">
            <div class="form-group">
                <label for="uname">Email Address</label>
                <input type="email" name="uname" id="uname" placeholder="Enter your email" required>
            </div>
            
            <div class="form-group">
                <label for="pass">Password</label>
                <input type="password" name="pass" id="pass" placeholder="Enter your password" required>
            </div>
            
            <button type="submit" name="submit" class="login-btn">Login</button>
            
            <p>Don't have an account? <a href="signup.php" class="signup-link">Sign Up</a></p>
        </form>
        
        <div class="chat-section">
            <h3>💬 Chat Access</h3>
            <p>Login to access the real-time chat feature and connect with other users!</p>
        </div>
    </div>
</body>
</html>