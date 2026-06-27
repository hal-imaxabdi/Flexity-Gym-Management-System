<?php include "config/db.php";?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flexity - Premium Gym System</title>
   
    <link rel="stylesheet" href="assets/css/index.css">
</head>
<body>
    <!-- Navigation -->
    <nav id="navbar">
        <div class="logo"><span>Flex</span>ity</div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="shapes">
            <div class="shape"></div>
            <div class="shape"></div>
            <div class="shape"></div>
            <div class="shape"></div>
        </div>
        
        <div class="hero-content">
            <h1 class="hero-title">Revolutionize Your <br> Gym Experience</h1>
            <p class="hero-subtitle">Elevate Your Strength, Embrace Your Potential, and Unleash the Power Within.</p>
            <div class="hero-buttons">
                <a href="auth/login.php" class="btn btn-primary">Get Started</a>
                <a href="#features" class="btn btn-secondary">Explore Features</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
<section class="features" id="features">
    <h2 class="section-title">Powerful Features</h2>
    <div class="feature-grid">
        <div class="feature-card">
            <div class="feature-icon">👤</div>
            <h3 class="feature-title">Membership Management</h3>
            <p class="feature-description">Choose from Basic, Standard, Premium or Annual plans with unique benefits tailored to your fitness goals.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📅</div>
            <h3 class="feature-title">Class Booking System</h3>
            <p class="feature-description">Browse and book a variety of classes including Yoga, HIIT Cardio, Boxing, and Weight Training with our experienced trainers.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">💰</div>
            <h3 class="feature-title">Secure Payment Processing</h3>
            <p class="feature-description">Track your payment history, manage subscriptions, and enjoy seamless transactions with our secure payment system.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📈</div>
            <h3 class="feature-title">Health Statistics Tracking</h3>
            <p class="feature-description">Monitor your weight, BMI, heart rate and other health metrics to track your progress over time.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">👨‍🏫</div>
            <h3 class="feature-title">Expert Trainer Access</h3>
            <p class="feature-description">Train with specialists in Strength Training, Yoga & Flexibility, and Boxing & Cardio through scheduled classes or personal sessions.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🔔</div>
            <h3 class="feature-title">Real-time Notifications</h3>
            <p class="feature-description">Stay updated with important gym announcements, membership updates, and class reminders through our notification system.</p>
        </div>
    </div>
</section>
    <!-- Call to Action -->
    <section class="cta" id="cta">
        <div class="cta-content">
            <h2 class="cta-title">Ready to Transform Your Gym?</h2>
            <p class="cta-subtitle">Join thousands of fitness businesses that trust Flexity to manage their operations.</p>
            <a href="auth/register.php" class="btn btn-primary">Start Free Trial</a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-logo"><span>Flexity</span></div>
            <p class="copyright">© 2025 Flexity. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('nav-scrolled');
            } else {
                navbar.classList.remove('nav-scrolled');
            }
        });
        
        // Feature cards animation
        const featureCards = document.querySelectorAll('.feature-card');
        
        const observerOptions = {
            threshold: 0.2
        };
        
        const observer = new IntersectionObserver(function(entries, observer) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeInUp 1s forwards';
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        featureCards.forEach(card => {
            observer.observe(card);
        });
       
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>