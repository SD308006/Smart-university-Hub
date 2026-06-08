// Admin Management JavaScript
let adminManagement = {
    loadAdmins: function(search = '') {
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/admin_management.php", true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        xhr.onload = function() {
            if (this.responseText && this.responseText.trim() !== '') {
                document.getElementById('admins-data').innerHTML = this.responseText;
            } else {
                document.getElementById('admins-data').innerHTML = '<tr><td colspan="6" class="text-center text-muted">No admins found</td></tr>';
            }
        };

        xhr.onerror = function() {
            showNotification('error', 'Failed to load admin list. Please refresh the page.');
        };
        xhr.send('get_admins=1&search=' + encodeURIComponent(search));
    },

    addAdmin: function(formData) {
        // Show loading state
        const submitBtn = document.querySelector('#addAdminForm button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Creating...';
        submitBtn.disabled = true;

        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/admin_management.php", true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        xhr.onload = function() {
            let response = JSON.parse(this.responseText);
            if (response.success) {
                // Reset form
                document.getElementById('addAdminForm').reset();

                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('addAdminModal'));
                if (modal) {
                    modal.hide();
                }

                // Reset button state
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;

                // Redirect to show PHP success message
                if (response.redirect) {
                    window.location.href = 'admin_management.php';
                }

            } else {
                // Show error message
                showNotification('error', response.message || 'Failed to create admin');

                // Reset button state
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }
        };

        xhr.onerror = function() {
            showNotification('error', 'Network error. Please try again.');
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        };

        let data = 'add_admin=1';
        for (let [key, value] of formData.entries()) {
            data += '&' + key + '=' + encodeURIComponent(value);
        }
        xhr.send(data);
    },

    deleteAdmin: function(adminId) {
        if (confirm('Are you sure you want to delete this admin?')) {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/admin_management.php", true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                let response = JSON.parse(this.responseText);
                if (response.success) {
                    // Redirect to show PHP success message
                    if (response.redirect) {
                        window.location.href = 'admin_management.php';
                    }
                } else {
                    showNotification('error', response.message || 'Failed to delete admin');
                }
            };

            xhr.onerror = function() {
                showNotification('error', 'Network error. Please try again.');
            };

            xhr.send('delete_admin=1&admin_id=' + adminId);
        }
    }
};

// Search functionality
function search_admin(value) {
    adminManagement.loadAdmins(value);
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    adminManagement.loadAdmins();

    // Handle add admin form submission
    document.getElementById('addAdminForm').addEventListener('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        adminManagement.addAdmin(formData);
    });

    // Listen for modal hidden event to ensure proper timing
    const addAdminModal = document.getElementById('addAdminModal');
    if (addAdminModal) {
        addAdminModal.addEventListener('hidden.bs.modal', function() {
            // Modal is fully closed, ensure list is refreshed
            setTimeout(function() {
                adminManagement.loadAdmins();
            }, 100);
        });
    }
});

// Enhanced notification function
function showNotification(type, msg) {
    let bs_class = (type == "success") ? "alert-success" : "alert-danger";
    let icon = (type == "success") ? "✅" : "❌";

    // Remove any existing notifications
    const existingNotifications = document.querySelectorAll('.notification-toast');
    existingNotifications.forEach(notification => notification.remove());

    let element = document.createElement('div');
    element.className = 'notification-toast';
    element.innerHTML = `
        <div class="alert ${bs_class} alert-dismissible fade show shadow-lg position-fixed"
             style="top: 20px; right: 20px; z-index: 9999; min-width: 300px; max-width: 400px;"
             role="alert">
            <div class="d-flex align-items-center">
                <span class="me-2 fs-5">${icon}</span>
                <div class="flex-grow-1">
                    <strong>${msg}</strong>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    `;

    document.body.appendChild(element);

    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        if (element && element.parentNode) {
            const bsAlert = new bootstrap.Alert(element.querySelector('.alert'));
            bsAlert.close();
        }
    }, 5000);
}

// Keep old alert function for backward compatibility
function alert(type, msg) {
    showNotification(type, msg);
}