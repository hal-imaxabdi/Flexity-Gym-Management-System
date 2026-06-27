// Common JavaScript functionality for admin pages

// Add active class to current nav item
document.addEventListener("DOMContentLoaded", function() {
    const currentPage = window.location.pathname.split("/").pop();
    const navLinks = document.querySelectorAll(".sidebar-menu a");

    navLinks.forEach(link => {
        const linkPage = link.getAttribute("href");
        if (linkPage === currentPage) {
            link.classList.add("active");
        } else {
            link.classList.remove("active");
        }
    });
});

// Auto-hide alerts after 5 seconds
document.addEventListener("DOMContentLoaded", function() {
    const alerts = document.querySelectorAll('.alert');
    if (alerts.length > 0) {
        setTimeout(() => {
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s ease';
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 500);
            });
        }, 5000);
    }
});

// Responsive sidebar toggle
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');

    if (sidebar && mainContent) {
        if (sidebar.classList.contains('collapsed')) {
            sidebar.classList.remove('collapsed');
            sidebar.style.width = '';
            mainContent.style.marginLeft = '';
        } else {
            sidebar.classList.add('collapsed');
            sidebar.style.width = '60px';
            mainContent.style.marginLeft = '60px';
        }
    }
}

// Add mobile responsive features
window.addEventListener('resize', function() {
    const width = window.innerWidth;
    const sidebar = document.querySelector('.sidebar');

    if (sidebar && width < 768 && !sidebar.classList.contains('collapsed')) {
        toggleSidebar();
    }
});

// Check mobile view on page load
document.addEventListener('DOMContentLoaded', function() {
    const width = window.innerWidth;
    const sidebar = document.querySelector('.sidebar');

    if (sidebar && width < 768 && !sidebar.classList.contains('collapsed')) {
        toggleSidebar();
    }
});

// Close modals when clicking outside
window.addEventListener('click', function(event) {
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });
});