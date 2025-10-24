<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - AgriPro</title>
    <link rel="stylesheet" href="../asset/CSS/signup.css">
</head>
<body>
    <a href="../index.php" class="home-link">🏠 Home</a>
    <a href="login.php" class="back-link">← Back to Login</a>
    
    <div class="signup-container">
        <div class="signup-header">
            <h1>🌱 AgriPro</h1>
            <p>Join our agricultural community today!</p>
        </div>
        
        <form method="post" action="../controller/signupCheck.php" enctype="multipart/form-data" class="signup-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="user-name">Full Name</label>
                    <input type="text" name="name" id="user-name" placeholder="Enter your full name" required>
                </div>
                <div class="form-group">
                    <label for="user-email">Email Address</label>
                    <input type="email" name="email" id="user-email" placeholder="Enter your email" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="user-phone">Phone Number</label>
                    <input type="text" name="phone" id="user-phone" placeholder="Enter your phone number" required>
                </div>
                <div class="form-group">
                    <label for="user-gender">Gender</label>
                    <select name="gender" id="user-gender" required>
                        <option value="">Select Gender</option>
                        <option value="MALE">Male</option>
                        <option value="FEMALE">Female</option>
                        <option value="OTHERS">Others</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label>User Type</label>
                <div class="radio-group">
                    <div class="radio-item">
                        <input type="radio" name="utype" value="admin" id="admin-type" required>
                        <label for="admin-type">Admin</label>
                    </div>
                    <div class="radio-item">
                        <input type="radio" name="utype" value="advisor" id="advisor-type" required>
                        <label for="advisor-type">Advisor</label>
                    </div>
                    <div class="radio-item">
                        <input type="radio" name="utype" value="farmer" id="farmer-type" required>
                        <label for="farmer-type">Farmer</label>
                    </div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="user-dob">Date of Birth</label>
                    <input type="date" name="dob" id="user-dob" required>
                </div>
                <div class="form-group">
                    <label for="user-pass">Password</label>
                    <input type="password" name="pass" id="user-pass" placeholder="Enter password" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="user-repass">Confirm Password</label>
                <input type="password" name="repass" id="user-repass" placeholder="Confirm your password" required>
            </div>
            
            <div class="file-input-group">
                <label for="user-image">Profile Picture</label>
                <input type="file" name="image" id="user-image" class="file-input" accept="image/jpg,image/png" required>
            </div>
            
            <button type="submit" name="submit" class="signup-btn">Create Account</button>
            
            <p>Already have an account? <a href="login.php" class="login-link">Login</a></p>
        </form>
    </div>
</body>
</html>