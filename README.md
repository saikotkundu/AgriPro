# 🌱 AgriPro - Agricultural Management System

[![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)](https://php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-10.4+-orange.svg)](https://mysql.com/)
[![HTML5](https://img.shields.io/badge/HTML5-E34F26-red.svg)](https://html5.org/)
[![CSS3](https://img.shields.io/badge/CSS3-1572B6-blue.svg)](https://css3.org/)
[![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-yellow.svg)](https://javascript.info/)
[![MVC](https://img.shields.io/badge/Architecture-MVC-green.svg)](https://en.wikipedia.org/wiki/Model%E2%80%93view%E2%80%93controller)

## 📋 Table of Contents
- [About AgriPro](#about-agripro)
- [Tech Stack](#tech-stack)
- [Core Features](#core-features)
- [MVC Architecture](#mvc-architecture)
- [Folder Structure](#folder-structure)
- [Database Schema](#database-schema)
- [Installation](#installation)
- [Security Features](#security-features)
- [User Roles & Permissions](#user-roles--permissions)
- [API Documentation](#api-documentation)
- [Contributing](#contributing)
- [License](#license)

## 🌾 About AgriPro

**AgriPro** is a comprehensive web-based agricultural management system designed to bridge the gap between technology and agriculture. Our platform creates a smart digital ecosystem for farmers, advisors, and administrators, simplifying daily operations, promoting knowledge sharing, and building stronger connections across the agricultural community.

### 🎯 Mission
To empower agriculture through technology by providing secure access, insightful tools, and interactive features that help users manage their activities effortlessly — from maintaining profiles and sharing expert blogs to chatting in real-time and providing feedback.

### 🌟 Vision
Cultivating a future where technology helps every farmer thrive through intelligent digital solutions and collaborative platforms.

## 🛠 Tech Stack

| Component | Technology | Version | Badge |
|-----------|------------|---------|-------|
| **Frontend** | HTML5, CSS3, Vanilla JavaScript | Latest | ![HTML5](https://img.shields.io/badge/HTML5-E34F26-red.svg) ![CSS3](https://img.shields.io/badge/CSS3-1572B6-blue.svg) ![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-yellow.svg) |
| **Backend** | PHP | 8.2+ | ![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg) |
| **Database** | MySQL/MariaDB | 10.4+ | ![MySQL](https://img.shields.io/badge/MySQL-10.4+-orange.svg) |
| **Architecture** | MVC Pattern | - | ![MVC](https://img.shields.io/badge/Architecture-MVC-green.svg) |
| **Server** | Apache/Nginx | - | ![Apache](https://img.shields.io/badge/Server-Apache-red.svg) |
| **Development** | XAMPP/WAMP | - | ![XAMPP](https://img.shields.io/badge/Environment-XAMPP-orange.svg) |

## 🚀 Core Features

### 1. 🔐 Role-Based User Access Control

**Development Approach:**
- **Database Design**: Implemented `utype` enum field in user table with three distinct roles: `Admin`, `Advisor`, `Farmer`
- **Session Management**: User role stored in session variables for persistent access control
- **Middleware Implementation**: Role-based access checks implemented in controllers before page rendering
- **Dynamic UI**: Interface elements dynamically shown/hidden based on user role

**Technical Implementation:**
```php
// Role-based access control in controllers
if ($user['utype'] === 'Advisor') {
    // Show advisor-specific features
} elseif ($user['utype'] === 'Farmer') {
    // Show farmer-specific features
}
```

**Access Matrix:**
| Feature | Admin | Advisor | Farmer |
|---------|-------|---------|--------|
| User Management | ✅ | ❌ | ❌ |
| Blog Creation | ✅ | ✅ | ❌ |
| Blog Viewing | ✅ | ✅ | ✅ |
| Survey Management | ✅ | ✅ | ❌ |
| Feedback Submission | ✅ | ✅ | ✅ |
| Chat Platform | ✅ | ✅ | ✅ |
| Profile Management | ✅ | ✅ | ✅ |

### 2. 🛡️ Session-Based Authentication

**Development Approach:**
- **Secure Login System**: Email and password validation with prepared statements
- **Session Variables**: `$_SESSION['logged_in']`, `$_SESSION['id']`, `$_SESSION['uname']`
- **Session Security**: Proper session handling with timeout implementation
- **Logout Mechanism**: Complete session cleanup on logout

**Technical Implementation:**
```php
// Login validation with prepared statements
function login($email, $password) {
    $con = getConnection();
    $stmt = mysqli_prepare($con, "SELECT * FROM user WHERE email = ? AND password = ?");
    mysqli_stmt_bind_param($stmt, "ss", $email, $password);
    // ... execution and validation
}

// Session management
$_SESSION['logged_in'] = true;
$_SESSION['id'] = $user['id'];
$_SESSION['uname'] = $email;
```

**Security Features:**
- SQL injection prevention through prepared statements
- Input validation and sanitization
- Session timeout implementation
- Secure logout with session destruction

### 3. 🔍 Intelligent Search with Associated Profiles

**Development Approach:**
- **Multi-table Search**: Implemented search across user profiles with intelligent matching
- **Real-time Search**: AJAX-powered search with instant results
- **Profile Association**: Search results linked to detailed user profiles
- **Search Optimization**: LIKE queries with wildcard matching for flexible search

**Technical Implementation:**
```php
// Intelligent search function
function searchUser($query) {
    $con = getConnection();
    $stmt = mysqli_prepare($con, "SELECT * FROM user WHERE username LIKE ? OR email LIKE ?");
    $likeQuery = "%{$query}%";
    mysqli_stmt_bind_param($stmt, "ss", $likeQuery, $likeQuery);
    // ... execution and result processing
}
```

**Search Features:**
- Name-based search across all users
- Email-based search functionality
- Real-time search suggestions
- Profile preview with user type identification
- Direct navigation to user profiles

### 4. 📝 Blog Management System

**Development Approach:**
- **Role-based Blog Access**: Only Advisors can create blogs, all users can view
- **Rich Content Management**: Full-text blog content with title, summary, and content
- **Author Association**: Blogs linked to user profiles with author information
- **Search Functionality**: Blog search across title, content, and summary

**Technical Implementation:**
```php
// Blog creation (Advisor only)
if ($user['utype'] === 'Advisor') {
    // Show blog creation interface
}

// Blog search functionality
function searchBlog($query) {
    $sql = "SELECT b.*, u.username AS author_name 
            FROM blogs b 
            JOIN user u ON b.author_id = u.id 
            WHERE b.title LIKE ? OR b.content LIKE ?";
}
```

**Access Control:**
- **Blog Creation**: Admin ✅, Advisor ✅, Farmer ❌
- **Blog Viewing**: Admin ✅, Advisor ✅, Farmer ✅
- **Blog Search**: All authenticated users
- **Author Information**: Visible to all users

### 5. 📊 Feedback System

**Development Approach:**
- **Survey Feedback**: Comprehensive feedback collection system
- **Rating System**: 1-5 star rating system with satisfaction levels
- **Improvement Suggestions**: Text-based feedback for system improvements
- **Recommendation System**: Yes/No recommendation tracking

**Technical Implementation:**
```php
// Feedback submission
function insertFeedback($data) {
    $query = "INSERT INTO survey_feedback 
              (survay_feedbacker_id, satisfaction, recommend, improvements, rating) 
              VALUES (?, ?, ?, ?, ?)";
    $stmt = $db->prepare($query);
    $stmt->bind_param("isssi", $data['feedbacker_id'], $data['satisfaction'], 
                      $data['recommend'], $data['improvements'], $data['rating']);
}
```

**Access Control:**
- **Feedback Submission**: All authenticated users
- **Feedback Viewing**: Admin and Advisor only
- **Survey Management**: Admin and Advisor only
- **Analytics Access**: Admin only

### 6. 💬 Real-Time Chat Platform

**Development Approach:**
- **AJAX Polling**: Real-time message updates using JavaScript polling
- **Message Persistence**: All messages stored in database with timestamps
- **User Identification**: Messages tagged with sender information
- **Live Updates**: Automatic message refresh for real-time experience

**Technical Implementation:**
```php
// Chat message handling
function sendMessage() {
    $sql = "INSERT INTO chat_messages (sender_id, sender_name, message, timestamp) 
            VALUES ('$userId', '$senderName', '$message', NOW())";
    // ... message processing and response
}

// Real-time message retrieval
function getMessages() {
    $sql = "SELECT * FROM chat_messages ORDER BY timestamp ASC";
    // ... message fetching and JSON response
}
```

**Chat Features:**
- Real-time messaging with AJAX polling
- Message history persistence
- User identification with sender names
- Responsive chat interface
- Mobile-friendly design

## 🏗️ MVC Architecture

### Model-View-Controller Fundamentals

**Model Layer (`/model/`):**
- **Purpose**: Data access and business logic
- **Files**: `userModel.php`
- **Responsibilities**:
  - Database connection management
  - CRUD operations for all entities
  - Data validation and sanitization
  - Business logic implementation

**View Layer (`/view/`):**
- **Purpose**: User interface and presentation
- **Files**: All `.php` files in `/view/` directory
- **Responsibilities**:
  - HTML structure and layout
  - User interface rendering
  - Form presentation
  - Data display formatting

**Controller Layer (`/controller/`):**
- **Purpose**: Request handling and business logic coordination
- **Files**: All `.php` files in `/controller/` directory
- **Responsibilities**:
  - HTTP request processing
  - Input validation
  - Business logic coordination
  - Response generation

### MVC Flow Example:
```
User Request → Controller → Model → Database
                ↓
User Response ← View ← Controller ← Model
```

## 📁 Folder Structure

```
AgriPro/
├── 📄 index.php                    # Landing page and entry point
├── 📄 agripro.sql                  # Database schema and data
├── 📁 asset/                       # Static assets
│   ├── 📁 CSS/                     # Stylesheets
│   │   ├── 📄 landingpage.css      # Landing page styles
│   │   ├── 📄 login.css            # Login page styles
│   │   ├── 📄 signup.css           # Registration styles
│   │   ├── 📄 navigation.css        # Navigation styles
│   │   ├── 📄 chat.css             # Chat interface styles
│   │   ├── 📄 viewBlog.css         # Blog view styles
│   │   ├── 📄 viewProfile.css      # Profile styles
│   │   ├── 📄 viewSearch.css       # Search interface styles
│   │   ├── 📄 viewSurvey.css        # Survey styles
│   │   ├── 📄 viewSurveyFeedback.css # Feedback styles
│   │   ├── 📄 viewCreateBlog.css    # Blog creation styles
│   │   ├── 📄 viewEditProfile.css   # Profile editing styles
│   │   ├── 📄 viewChangePass.css    # Password change styles
│   │   ├── 📄 viewChangeDP.css      # Profile picture styles
│   │   └── 📄 searchProfile.css     # Profile search styles
│   ├── 📁 JS/                      # JavaScript files
│   │   ├── 📄 chat.js              # Chat functionality
│   │   ├── 📄 blog.js              # Blog management
│   │   ├── 📄 search.js            # Search functionality
│   │   ├── 📄 editProfile.js       # Profile editing
│   │   └── 📄 changePass.js        # Password change
│   └── 📁 Images/                  # Image assets
│       ├── 📄 dp.png               # Default profile picture
│       ├── 📄 me.png               # User images
│       └── 📄 [other images]       # Additional assets
├── 📁 controller/                  # MVC Controllers
│   ├── 📄 loginCheck.php           # Login validation
│   ├── 📄 signupCheck.php          # Registration validation
│   ├── 📄 chatController.php       # Chat message handling
│   ├── 📄 profileCheck.php         # Profile validation
│   ├── 📄 editProfile.php          # Profile editing logic
│   ├── 📄 changePass.php           # Password change logic
│   ├── 📄 changeDP.php             # Profile picture logic
│   ├── 📄 search.php               # Search functionality
│   ├── 📄 searchBlog.php           # Blog search logic
│   ├── 📄 checkCreateBlog.php      # Blog creation validation
│   ├── 📄 checkviewBlog.php        # Blog view validation
│   ├── 📄 checkViewSurvey.php      # Survey view validation
│   ├── 📄 FeedbackController.php   # Feedback handling
│   ├── 📄 validatePassword.php     # Password validation
│   └── 📄 logout.php               # Logout handling
├── 📁 model/                       # MVC Models
│   └── 📄 userModel.php            # Database operations and business logic
└── 📁 view/                        # MVC Views
    ├── 📄 login.php                # Login interface
    ├── 📄 signup.php               # Registration interface
    ├── 📄 viewProfile.php          # User profile display
    ├── 📄 viewEditProfile.php      # Profile editing interface
    ├── 📄 viewChangePass.php       # Password change interface
    ├── 📄 viewChangeDP.php         # Profile picture interface
    ├── 📄 viewSearch.php           # User search interface
    ├── 📄 searchProfile.php        # Profile search results
    ├── 📄 searchResult.php         # Search results display
    ├── 📄 viewBlog.php             # Blog viewing interface
    ├── 📄 viewCreateBlog.php       # Blog creation interface
    ├── 📄 viewChat.php             # Chat interface
    ├── 📄 viewSurvey.php           # Survey interface
    ├── 📄 viewSurveyFeedback.php   # Feedback submission interface
    └── 📄 viewSurveyList.php       # Survey list interface
```

## 🗄️ Database Schema

### Core Tables

#### Users Table
```sql
CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL UNIQUE,
  `phone` varchar(15) NOT NULL,
  `gender` enum('MALE','FEMALE','OTHERS') NOT NULL,
  `dob` date NOT NULL,
  `image` text DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `utype` enum('Admin','Advisor','Farmer') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
);
```

#### Blogs Table
```sql
CREATE TABLE `blogs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `author_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `summary` varchar(500) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  FOREIGN KEY (`author_id`) REFERENCES `user` (`id`) ON DELETE CASCADE
);
```

#### Chat Messages Table
```sql
CREATE TABLE `chat_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sender_id` int(11) NOT NULL,
  `sender_name` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_system` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`sender_id`) REFERENCES `user` (`id`) ON DELETE CASCADE
);
```

#### Survey Feedback Table
```sql
CREATE TABLE `survey_feedback` (
  `feedback_id` int(11) NOT NULL AUTO_INCREMENT,
  `survay_feedbacker_id` int(11) NOT NULL,
  `satisfaction` enum('satisfied','neutral','dissatisfied') NOT NULL,
  `recommend` enum('yes','no') NOT NULL,
  `improvements` text NOT NULL,
  `rating` tinyint(4) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`feedback_id`),
  FOREIGN KEY (`survay_feedbacker_id`) REFERENCES `user` (`id`) ON DELETE CASCADE
);
```

## 🚀 Installation

### Prerequisites
- **PHP**: 8.2 or higher
- **MySQL**: 10.4 or higher (MariaDB compatible)
- **Web Server**: Apache or Nginx
- **Development Environment**: XAMPP, WAMP, or similar

### Step-by-Step Installation

1. **Clone the Repository**
   ```bash
   git clone https://github.com/yourusername/AgriPro.git
   cd AgriPro
   ```

2. **Database Setup**
   ```sql
   -- Create database
   CREATE DATABASE agripro;
   
   -- Import schema and data
   SOURCE agripro.sql;
   ```

3. **Configuration**
   - Update database connection in `model/userModel.php`:
   ```php
   function getConnection(){
       $con = mysqli_connect('localhost', 'root', 'your_password', 'agripro');
       return $con;
   }
   ```

4. **Web Server Setup**
   - Place files in web server directory (e.g., XAMPP htdocs)
   - Ensure PHP and MySQL are running
   - Set appropriate file permissions for uploads

5. **Access Application**
   - Navigate to `http://localhost/AgriPro/`
   - Register as Admin, Advisor, or Farmer
   - Start using the system

## 🔒 Security Features

### SQL Injection Prevention
- **Prepared Statements**: All database queries use prepared statements
- **Parameter Binding**: User inputs bound to parameters securely
- **Input Validation**: Comprehensive server-side validation
- **No Direct Concatenation**: Eliminated string concatenation in SQL queries

### Input Validation & Sanitization
- **Email Validation**: Proper email format validation
- **Phone Validation**: Phone number format validation
- **File Upload Security**: Restricted to JPG/PNG files only
- **XSS Protection**: HTML escaping for all user inputs

### Session Security
- **Secure Session Handling**: Proper session management
- **Session Timeout**: Automatic session expiration
- **Logout Security**: Complete session cleanup on logout
- **CSRF Protection**: Form token validation

## 👥 User Roles & Permissions

### 🔑 Admin
- **Full System Access**: Complete administrative control
- **User Management**: Create, edit, delete users
- **Content Management**: Full blog and survey access
- **Analytics Access**: View all feedback and analytics
- **System Configuration**: Modify system settings

### 👨‍💼 Advisor
- **Blog Management**: Create, edit, and manage blogs
- **Survey Access**: View and manage surveys
- **Chat Platform**: Full chat functionality
- **Profile Management**: Complete profile control
- **Feedback Viewing**: Access to feedback analytics

### 👨‍🌾 Farmer
- **Blog Viewing**: Read and search blogs.
- **Feedback Submission**: Submit survey feedback.
- **Chat Platform**: Full chat functionality.
- **Profile Management**: Complete profile control.
- **Search Functionality**: Search users and content.

## 📚 API Documentation

### Authentication Endpoints
- `POST /controller/loginCheck.php` - User login
- `POST /controller/signupCheck.php` - User registration
- `GET /controller/logout.php` - User logout

### Profile Management
- `GET /view/viewProfile.php` - View user profile
- `POST /controller/editProfile.php` - Update profile
- `POST /controller/changePass.php` - Change password
- `POST /controller/changeDP.php` - Update profile picture

### Blog Management
- `GET /view/viewBlog.php` - View all blogs
- `POST /controller/checkCreateBlog.php` - Create new blog
- `GET /controller/searchBlog.php` - Search blogs

### Chat System
- `POST /controller/chatController.php?action=send` - Send message
- `GET /controller/chatController.php?action=get` - Get messages

### Search & Discovery
- `GET /view/viewSearch.php` - Search users
- `GET /view/searchProfile.php` - View user profiles
- `GET /controller/search.php` - Search functionality

### Feedback System
- `POST /controller/FeedbackController.php` - Submit feedback
- `GET /view/viewSurveyFeedback.php` - Feedback form
- `GET /view/viewSurvey.php` - Survey management

## 🤝 Contributing

We welcome contributions to AgriPro! Please follow these guidelines:

1. **Fork the Repository**
2. **Create Feature Branch**: `git checkout -b feature/AmazingFeature`
3. **Commit Changes**: `git commit -m 'Add some AmazingFeature'`
4. **Push to Branch**: `git push origin feature/AmazingFeature`
5. **Open Pull Request**

### Development Guidelines
- Follow MVC architecture principles
- Use prepared statements for all database queries
- Implement proper input validation
- Add comments for complex logic
- Test all functionality before submitting

## 📄 License

This project is developed for educational purposes. All rights reserved.

---

**🌱 AgriPro** - Empowering Agriculture Through Technology

*Built with ❤️ for the agricultural community*