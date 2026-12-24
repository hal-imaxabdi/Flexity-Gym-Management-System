<?php include '../config/db.php';?>
<!-- Footer -->
 <style>
    /* Footer */
footer {
    background-color: #111;
    color: white;
    padding: 2rem;
    margin-top: 3rem;
}

.footer-content {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
} 

.footer-logo {
    font-size: 1.5rem;
    font-weight: 700;
    color: #ff4d4d;
}

.footer-logo span {
    color: white;
}

.copyright {
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.7);
}

/* Media Queries */
@media (max-width: 768px) {
    .footer-content {
        flex-direction: column;
        text-align: center;
    }
    
    .footer-logo {
        margin-bottom: 1rem;
    }
}
 </style>
<footer>
        <div class="footer-content">
            <div class="footer-logo"><img src="../assets/images/logo/flexity-light.png" alt="Flexity" style="height:28px;width:auto;max-width:100%;vertical-align:middle"></div>
            <p class="copyright">&copy; <?= date('Y') ?> Flexity Gym. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Image Slider
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.slider-dot');
        const slider = document.querySelector('.slider');
        
        // Initialize slider
        function initSlider() {
            updateSlider();
            // Auto slide every 5 seconds
            setInterval(() => {
                changeSlide(1);
            }, 5000);
        }
        
        // Change slide with direction
        function changeSlide(direction) {
            currentSlide = (currentSlide + direction + slides.length) % slides.length;
            updateSlider();
        }
        
        // Go to specific slide
        function goToSlide(slideIndex) {
            currentSlide = slideIndex;
            updateSlider();
        }
        
        // Update slider position and active dot
        function updateSlider() {
            slider.style.transform = `translateX(-${currentSlide * 100}%)`;
            
            // Update active dot
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentSlide);
            });
        }
        
        // Initialize slider when DOM is loaded
        document.addEventListener('DOMContentLoaded', initSlider);
        
        // Add confirmation dialog for cancel buttons
        document.addEventListener('DOMContentLoaded', function() {
            const confirmBtns = document.querySelectorAll('[data-confirm]');
            confirmBtns.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    if (!confirm(this.getAttribute('data-confirm'))) {
                        e.preventDefault();
                    }
                });
            });
        });

        // Navigation scroll effect
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('nav');
            if (window.scrollY > 50) {
                nav.classList.add('nav-scrolled');
            } else {
                nav.classList.remove('nav-scrolled');
            }
        });
    </script>
</body>
</html> 