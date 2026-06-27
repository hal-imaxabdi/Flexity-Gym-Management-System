 document.addEventListener('DOMContentLoaded', function() {
    // Tab functionality
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const tabId = this.getAttribute('data-tab');
            
            // Remove active class from all buttons and tabs
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabContents.forEach(content => content.classList.remove('active'));
            
            // Add active class to current button and tab
            this.classList.add('active');
            document.getElementById(tabId).classList.add('active');
        });
    }); 
     
    // Booking modal functionality
    const bookingModal = document.getElementById('bookingModal');
    const bookNowButtons = document.querySelectorAll('.book-now-btn');
    const closeModalButtons = document.querySelectorAll('.close-modal');
    const cancelBookingBtn = document.getElementById('cancelBookingBtn');
    
    bookNowButtons.forEach(button => {
        button.addEventListener('click', function() {
            const classId = this.getAttribute('data-class-id');
            const className = this.getAttribute('data-class-name');
            const classDate = this.getAttribute('data-class-date');
            const classTime = this.getAttribute('data-class-time');
            
            document.getElementById('bookingClassId').value = classId;
            document.getElementById('modalClassName').textContent = className;
            document.getElementById('modalClassDate').textContent = classDate;
            document.getElementById('modalClassTime').textContent = classTime;
            
            bookingModal.style.display = 'flex';
        });
    });
    
    // Cancel booking modal functionality
    const cancelModal = document.getElementById('cancelModal');
    const cancelBookingButtons = document.querySelectorAll('.cancel-booking-btn');
    const cancelCancelBtn = document.getElementById('cancelCancelBtn');
    
    cancelBookingButtons.forEach(button => {
        button.addEventListener('click', function() {
            const bookingId = this.getAttribute('data-booking-id');
            const className = this.getAttribute('data-class-name');
            const classDate = this.getAttribute('data-class-date');
            const classTime = this.getAttribute('data-class-time');
            
            document.getElementById('cancelBookingId').value = bookingId;
            document.getElementById('modalCancelClassName').textContent = className;
            document.getElementById('modalCancelClassDate').textContent = classDate;
            document.getElementById('modalCancelClassTime').textContent = classTime;
            
            cancelModal.style.display = 'flex';
        });
    });
    
    // Close modal functionality
    closeModalButtons.forEach(button => {
        button.addEventListener('click', function() {
            bookingModal.style.display = 'none';
            cancelModal.style.display = 'none';
        });
    });
    
    cancelBookingBtn.addEventListener('click', function() {
        bookingModal.style.display = 'none';
    });
    
    cancelCancelBtn.addEventListener('click', function() {
        cancelModal.style.display = 'none';
    });
    
    // Close modals when clicking outside of them
    window.addEventListener('click', function(event) {
        if (event.target === bookingModal) {
            bookingModal.style.display = 'none';
        }
        if (event.target === cancelModal) {
            cancelModal.style.display = 'none';
        }
    });
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    if (alerts.length > 0) {
        setTimeout(function() {
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s ease';
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 500);
            });
        }, 5000);
    }
    
    // Add animation effect to cards
    const classCards = document.querySelectorAll('.class-card');
    classCards.forEach((card, index) => {
        card.style.animation = `fadeIn 0.5s ease forwards ${index * 0.1}s`;
        card.style.opacity = '0';
    });
}) 