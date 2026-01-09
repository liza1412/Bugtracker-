/**
 * BugTracker - Main JavaScript
 * Handles interactive features and AJAX requests
 */

// Wait for DOM to be ready
document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize all features
    initStatusUpdate();
    initDeleteConfirmation();
    initFormValidation();
    
});

/**
 * Initialize status update functionality
 * Updates ticket status via AJAX when dropdown changes
 */
function initStatusUpdate() {
    const statusSelects = document.querySelectorAll('.status-select');
    
    statusSelects.forEach(select => {
        select.addEventListener('change', function() {
            const ticketId = this.dataset.ticketId;
            const newStatus = this.value;
            
            updateTicketStatus(ticketId, newStatus, this);
        });
    });
}

/**
 * Update ticket status via AJAX
 * 
 * @param {number} ticketId Ticket ID
 * @param {number} status New status value
 * @param {HTMLElement} selectElement The select element that triggered the change
 */
function updateTicketStatus(ticketId, status, selectElement) {
    const formData = new FormData();
    formData.append('ticket_id', ticketId);
    formData.append('status', status);
    
    fetch('/controllers/update_status.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Status updated successfully', 'success');
            
            // Reload page to update statistics
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            showNotification('Error updating status: ' + (data.message || 'Unknown error'), 'error');
            // Reset select to original value if update failed
            selectElement.value = selectElement.dataset.originalValue;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Network error occurred', 'error');
        selectElement.value = selectElement.dataset.originalValue;
    });
}

/**
 * Initialize delete confirmation
 * Shows confirmation dialog before deleting tickets
 */
function initDeleteConfirmation() {
    const deleteButtons = document.querySelectorAll('.delete-ticket');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            if (confirm('Are you sure you want to delete this ticket? This action cannot be undone.')) {
                const ticketId = this.dataset.ticketId;
                deleteTicket(ticketId);
            }
        });
    });
}

/**
 * Delete ticket via AJAX
 * 
 * @param {number} ticketId Ticket ID to delete
 */
function deleteTicket(ticketId) {
    const formData = new FormData();
    formData.append('ticket_id', ticketId);
    
    fetch('/controllers/delete_ticket.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Ticket deleted successfully', 'success');
            
            // Reload page to update the list
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            showNotification('Error deleting ticket: ' + (data.message || 'Unknown error'), 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Network error occurred', 'error');
    });
}

/**
 * Initialize form validation
 * Validates forms before submission
 */
function initFormValidation() {
    const forms = document.querySelectorAll('form[data-validate]');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
    });
}

/**
 * Validate form inputs
 * 
 * @param {HTMLFormElement} form Form to validate
 * @returns {boolean} True if form is valid
 */
function validateForm(form) {
    let isValid = true;
    const requiredFields = form.querySelectorAll('[required]');
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            isValid = false;
            showFieldError(field, 'This field is required');
        } else {
            clearFieldError(field);
        }
    });
    
    // Validate email fields
    const emailFields = form.querySelectorAll('input[type="email"]');
    emailFields.forEach(field => {
        if (field.value && !isValidEmail(field.value)) {
            isValid = false;
            showFieldError(field, 'Please enter a valid email address');
        }
    });
    
    // Validate password confirmation
    const password = form.querySelector('input[name="password"]');
    const passwordConfirm = form.querySelector('input[name="password_confirm"]');
    
    if (password && passwordConfirm && password.value !== passwordConfirm.value) {
        isValid = false;
        showFieldError(passwordConfirm, 'Passwords do not match');
    }
    
    return isValid;
}

/**
 * Show field validation error
 * 
 * @param {HTMLElement} field Input field
 * @param {string} message Error message
 */
function showFieldError(field, message) {
    clearFieldError(field);
    
    field.classList.add('error');
    field.style.borderColor = '#ff4444';
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'field-error';
    errorDiv.style.color = '#ff4444';
    errorDiv.style.fontSize = '0.875rem';
    errorDiv.style.marginTop = '0.25rem';
    errorDiv.textContent = message;
    
    field.parentNode.appendChild(errorDiv);
}

/**
 * Clear field validation error
 * 
 * @param {HTMLElement} field Input field
 */
function clearFieldError(field) {
    field.classList.remove('error');
    field.style.borderColor = '';
    
    const existingError = field.parentNode.querySelector('.field-error');
    if (existingError) {
        existingError.remove();
    }
}

/**
 * Validate email format
 * 
 * @param {string} email Email address
 * @returns {boolean} True if valid email
 */
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Show notification message
 * 
 * @param {string} message Notification message
 * @param {string} type Notification type (success, error, info)
 */
function showNotification(message, type = 'info') {
    // Remove existing notification
    const existing = document.querySelector('.notification');
    if (existing) {
        existing.remove();
    }
    
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    
    // Styling
    notification.style.position = 'fixed';
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.padding = '1rem 1.5rem';
    notification.style.borderRadius = '8px';
    notification.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
    notification.style.zIndex = '9999';
    notification.style.fontFamily = 'Space Grotesk, sans-serif';
    notification.style.fontWeight = '500';
    notification.style.maxWidth = '400px';
    notification.style.animation = 'slideIn 0.3s ease';
    
    // Color based on type
    if (type === 'success') {
        notification.style.backgroundColor = '#d1e7dd';
        notification.style.color = '#0f5132';
    } else if (type === 'error') {
        notification.style.backgroundColor = '#f8d7da';
        notification.style.color = '#842029';
    } else {
        notification.style.backgroundColor = '#cfe2ff';
        notification.style.color = '#084298';
    }
    
    document.body.appendChild(notification);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 5000);
}

// Add animation styles
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);
