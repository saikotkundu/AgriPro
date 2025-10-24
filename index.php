<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgriPro - Agricultural Management System</title>
    <link rel="stylesheet" href="asset/CSS/landingpage.css" />
</head>

<body>
    <header class="header">
        <nav class="nav">
            <a href="#" class="logo">🌱 AgriPro</a>
            <div class="nav-links">
                <a href="#features">Features</a>
                <a href="#about">About</a>
                <a href="#contact">Contact</a>
            </div>
        </nav>
    </header>

    <main class="hero">
        <div class="hero-content">
            <h1>Welcome to AgriPro</h1>
            <p>Your comprehensive agricultural management system designed to help farmers, advisors, and agricultural
                businesses thrive in the modern world.</p>
            <div class="cta-buttons">
                <a href="./view/login.php" class="btn btn-primary">Login</a>
                <a href="./view/signup.php" class="btn btn-secondary">Sign Up</a>
            </div>
        </div>
    </main>

    <!-- feature section -->
    <section class="features" id="features">
        <h2>Key Features</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">👨‍🌾</div>
                <h3>Role-Based User Access</h3>
                <p>3 Roles (Admin, Advisor, and Farmer)</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🛡️🔐</div>
                <h3>Session-Based Authentication</h3>
                <p>For securing data</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">👨‍💼</div>
                <h3>Dashboard</h3>
                <p>All the core feature among all the user such as edit profile, change account password, and change
                    profile image</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔎</div>
                <h3>Search</h3>
                <p>Search throughout all the user of the system and connected through the respective associated account.
                </p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🪶</div>
                <h3>Blogs</h3>
                <p>Writing agriculture related blog by the role advisor only and other role can view the blogs</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🌟</div>
                <h3>Feedback</h3>
                <p>The user role farmer can give feedback according to the co-operative and advisor role can view these
                    feedbacks</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💬</div>
                <h3>Chat Platform</h3>
                <p>Connect with experts and fellow farmers through our integrated chat system.</p>
            </div>
        </div>
    </section>

    <!-- about section -->
    <section class="about" id="about">
        <h2 align='center'>About AgriPro</h2>
        <p class="about-me-text">
            Our platform is designed to bridge the gap between technology and agriculture, creating a smart digital
            ecosystem for farmers, advisors, and administrators. We aim to simplify daily operations, promote knowledge
            sharing, and build stronger connections across the agricultural community. With secure access, insightful
            tools, and interactive features, users can manage their activities effortlessly — from maintaining profiles
            and sharing expert blogs to chatting in real time and providing feedback. Every element of our system is
            crafted to make farming smarter, communication easier, and collaboration more meaningful. Together, we’re
            cultivating a future where technology helps every farmer thrive. 🌱<br><br>
            Explore Our Powerful Features 🚀<br><br>
            👨‍🌾 Role-Based User Access<br><br>

            We value structure and simplicity. That’s why our system includes three user roles — Admin, Advisor, and
            Farmer. Each role gets a tailored experience, ensuring smooth operations, secure data handling, and easy
            navigation for everyone.<br><br>

            🛡️🔐 Session-Based Authentication<br><br>

            Your data deserves the highest level of protection. Our session-based authentication system keeps your
            information safe, ensuring secure logins and uninterrupted access every time you use the platform.<br><br>

            👨‍💼 Personalized Dashboard<br><br>

            Manage everything from one place! Each user gets a clean and intuitive dashboard to edit profiles, change
            passwords, update profile images, and access all their key features without hassle.<br><br>

            🔎 Smart Search<br><br>

            Need to find someone fast? Our powerful search feature helps you quickly locate any user in the system and
            connect with their associated account — making collaboration easy and efficient.<br><br>

            🪶 Advisor Blogs<br><br>

            Knowledge is meant to be shared! Advisors can create and publish agriculture-related blogs, offering
            insights, expert advice, and the latest trends. Farmers and other users can read, learn, and grow from these
            valuable resources.<br><br>

            🌟 Feedback System<br><br>

            We believe in two-way communication. Farmers can share feedback about their experiences, helping advisors
            and co-operatives understand their needs better and continuously improve their support and services.<br><br>

            💬 Real-Time Chat Platform<br><br>

            Stay connected anytime, anywhere! Our built-in chat system lets farmers and advisors communicate instantly —
            ask questions, share updates, and build a strong, supportive agricultural community. 🌱<br><br>
        </p>
    </section>

    <!-- contact section -->
    <section class="contact" id="contact">
        <h2 align="center">Contact Us</h2>
        <p align="center">
            Have questions, suggestions, or want to collaborate? We’d love to hear from you! Fill out the form below,
            or reach out to us directly through email or phone. Our team is always here to help. 🌟
        </p>

        <div class="contact-container"
            style="max-width: 800px; margin: 2rem auto; display: flex; gap: 2rem; flex-wrap: wrap;">
            <!-- Contact Form -->
            <form style="flex: 1; min-width: 300px;">
                <label for="name">Name:</label><br>
                <input type="text" id="name" name="name" placeholder="Your Name" required
                    style="width: 100%; padding: 0.5rem; margin-bottom: 1rem;"><br>

                <label for="email">Email:</label><br>
                <input type="email" id="email" name="email" placeholder="Your Email" required
                    style="width: 100%; padding: 0.5rem; margin-bottom: 1rem;"><br>

                <label for="message">Message:</label><br>
                <textarea id="message" name="message" rows="5" placeholder="Write your message..." required
                    style="width: 100%; padding: 0.5rem; margin-bottom: 1rem;"></textarea><br>

                <button type="submit"
                    style="padding: 0.7rem 1.5rem; background-color: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer;">
                    Send Message
                </button>
            </form>

            <!-- Contact Details -->
            <div class="contact-details" style="flex: 1; min-width: 300px;">
                <h3>Reach Us Directly</h3>
                <p><strong>Email:</strong> contact@agrihub.com</p>
                <p><strong>Phone:</strong> +91 98765 43210</p>
                <p><strong>Address:</strong> 123 Green Fields Road, Farm City, India</p>

                <h3>Follow Us</h3>
                <p>
                    <a href="#">🌐 Website</a> |
                    <a href="#">📘 Facebook</a> |
                    <a href="#">🐦 Twitter</a> |
                    <a href="#">📸 Instagram</a>
                </p>
            </div>
        </div>
    </section>



    <footer class="footer">
        <p>&copy; 2024 AgriPro. All rights reserved. | <a target="_blank"
                href="https://github.com/CodePoint-46615">CodePoint-46615</a> | <a target="_blank"
                href="https://codepoint-46615.github.io/">Saikot Kundu</a></p>
    </footer>
</body>

</html>