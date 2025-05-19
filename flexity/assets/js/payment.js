document.addEventListener('DOMContentLoaded', function() {
            // Tab functionality
            const tabs = document.querySelectorAll('.tab');
            const tabContents = document.querySelectorAll('.tab-content');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const tabId = tab.getAttribute('data-tab');
                    
                    // Remove active class from all tabs and contents
                    tabs.forEach(t => t.classList.remove('active'));
                    tabContents.forEach(content => content.classList.remove('active'));
                    
                    // Add active class to current tab and content
                    tab.classList.add('active');
                    document.getElementById(tabId + '-tab').classList.add('active');
                });
            });
            
            // Membership plan selection
            const membershipPlans = document.querySelectorAll('.membership-plan');
            const selectedMembershipInput = document.getElementById('selected_membership_id');
            
            membershipPlans.forEach(plan => {
                plan.addEventListener('click', () => {
                    // Remove selected class from all plans
                    membershipPlans.forEach(p => p.classList.remove('selected'));
                    
                    // Add selected class to current plan
                    plan.classList.add('selected');
                    
                    // Update hidden input with selected plan id
                    selectedMembershipInput.value = plan.getAttribute('data-id');
                });
            });
            
            // Payment method selection for membership
            const membershipPaymentMethods = document.querySelectorAll('#membership-payment-methods .payment-method');
            const membershipPaymentMethodInput = document.getElementById('membership_payment_method');
            
            membershipPaymentMethods.forEach(method => {
                method.addEventListener('click', () => {
                    // Remove selected class from all methods
                    membershipPaymentMethods.forEach(m => m.classList.remove('selected'));
                    
                    // Add selected class to current method
                    method.classList.add('selected');
                    
                    // Update hidden input with selected method
                    membershipPaymentMethodInput.value = method.getAttribute('data-method');
                });
            });
            
            // Payment method selection for other payments
            const otherPaymentMethods = document.querySelectorAll('#other-payment-methods .payment-method');
            const otherPaymentMethodInput = document.getElementById('other_payment_method');
            
            otherPaymentMethods.forEach(method => {
                method.addEventListener('click', () => {
                    // Remove selected class from all methods
                    otherPaymentMethods.forEach(m => m.classList.remove('selected'));
                    
                    // Add selected class to current method
                    method.classList.add('selected');
                    
                    // Update hidden input with selected method
                    otherPaymentMethodInput.value = method.getAttribute('data-method');
                });
            });
            
            // Form validation
            const membershipForm = document.getElementById('membership-form');
            membershipForm.addEventListener('submit', function(e) {
                if (!selectedMembershipInput.value) {
                    e.preventDefault();
                    alert('Please select a membership plan.');
                    return;
                }
                
                if (!membershipPaymentMethodInput.value) {
                    e.preventDefault();
                    alert('Please select a payment method.');
                    return;
                }
            });
            
            const paymentForm = document.getElementById('payment-form');
            paymentForm.addEventListener('submit', function(e) {
                if (!otherPaymentMethodInput.value) {
                    e.preventDefault();
                    alert('Please select a payment method.');
                    return;
                }
            });
        });