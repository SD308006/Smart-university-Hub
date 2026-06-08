<?php
session_start();
require('../inc/essentials.php');
requireSuperAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Management - Smart University Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Poppins', sans-serif;
            background: #f5f7fa;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 100%;
            margin: 0;
            padding: 20px;
        }

        /* Header Section */
        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 25px;
            text-align: center;
            position: relative;
        }

        .dashboard-header h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
        }

        .dashboard-header p {
            margin: 10px 0 0 0;
            font-size: 1.1rem;
            opacity: 0.95;
            font-weight: 500;
        }

        /* Top Bar Buttons */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
            flex-wrap: wrap;
        }

        .nav-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            border: none;
            border-radius: 12px;
            font-size: 1.05rem;
            font-weight: 600;
            background: #f3f7fa;
            color: #222;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            text-decoration: none;
        }

        .nav-btn:hover {
            background: #06b6d4;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(6,182,212,0.3);
        }

        .nav-btn.active {
            background: #06b6d4;
            color: #fff;
        }

        .nav-btn i {
            font-size: 1.2rem;
        }

        /* Main Layout - Two Panels */
        .main-layout {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        /* Left Panel - Form & Search */
        .left-panel {
            background: white;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            height: fit-content;
        }

        .panel-title {
            color: #222;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Search Input */
        .search-section {
            margin-bottom: 28px;
        }

        .search-input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }

        .search-input:focus {
            outline: none;
            border-color: #06b6d4;
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
        }

        /* Form Section */
        .form-section {
            margin-top: 30px;
        }

        .form-section h3 {
            color: #374151;
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #e5e7eb;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            color: #374151;
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-input, .form-select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: #06b6d4;
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }

        .btn-submit {
            flex: 1;
            padding: 14px 24px;
            border: none;
            border-radius: 10px;
            font-size: 1.05rem;
            font-weight: 600;
            background: linear-gradient(135deg, #38e97b 0%, #43e97b 100%);
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(56, 233, 123, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(56, 233, 123, 0.4);
        }

        .btn-cancel {
            flex: 1;
            padding: 14px 24px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 1.05rem;
            font-weight: 600;
            background: white;
            color: #6b7280;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-cancel:hover {
            background: #f9fafb;
            border-color: #d1d5db;
        }

        /* Right Panel - Admin List */
        .right-panel {
            background: white;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            min-height: 400px;
        }

        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 400px;
            color: #9ca3af;
            text-align: center;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        .empty-state p {
            font-size: 1.2rem;
            font-weight: 500;
        }

        /* Admin Table */
        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .admin-table th {
            padding: 16px;
            text-align: left;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .admin-table td {
            padding: 16px;
            border-bottom: 1px solid #e5e7eb;
            color: #374151;
            font-size: 0.95rem;
        }

        .admin-table tbody tr:hover {
            background: #f9fafb;
        }

        .admin-table tbody tr.disabled {
            opacity: 0.6;
            background: #f3f4f6;
        }

        .role-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .role-badge.job-manager {
            background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
            color: white;
        }

        .role-badge.schedule-manager {
            background: linear-gradient(135deg, #06b6d4 0%, #22d3ee 100%);
            color: white;
        }

        .role-badge.event-manager {
            background: linear-gradient(135deg, #38e97b 0%, #43e97b 100%);
            color: white;
        }

        .role-badge.contest-manager {
            background: linear-gradient(135deg, #ec4899 0%, #f472b6 100%);
            color: white;
        }

        .role-badge.poll-manager {
            background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
            color: white;
        }

        .role-badge.content-manager {
            background: linear-gradient(135deg, #805ad5 0%, #b794f4 100%);
            color: white;
        }

        .role-badge.student-affairs {
            background: linear-gradient(135deg, #3182ce 0%, #6b8dd6 100%);
            color: white;
        }

        .role-badge.superadmin {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            border: none;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .btn-edit {
            background: #eff6ff;
            color: #3b82f6;
        }

        .btn-edit:hover:not(:disabled) {
            background: #3b82f6;
            color: white;
            transform: translateY(-2px);
        }

        .btn-delete {
            background: #fef2f2;
            color: #ef4444;
        }

        .btn-delete:hover:not(:disabled) {
            background: #ef4444;
            color: white;
            transform: translateY(-2px);
        }

        .btn-icon:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        /* Modal/Popup */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 16px;
            padding: 32px;
            max-width: 450px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        .modal-content i {
            font-size: 3.5rem;
            color: #ef4444;
            margin-bottom: 16px;
        }

        .modal-content h3 {
            color: #1f2937;
            font-size: 1.5rem;
            margin-bottom: 12px;
        }

        .modal-content p {
            color: #6b7280;
            font-size: 1rem;
            margin-bottom: 24px;
        }

        .modal-actions {
            display: flex;
            gap: 12px;
        }

        .btn-confirm {
            flex: 1;
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            background: #ef4444;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-confirm:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }

        .btn-modal-cancel {
            flex: 1;
            padding: 12px 24px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            background: white;
            color: #6b7280;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-modal-cancel:hover {
            background: #f9fafb;
        }

        /* Alert Messages */
        .alert {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .alert-error {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }

        .alert i {
            font-size: 1.5rem;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .main-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 10px;
            }

            .dashboard-header h1 {
                font-size: 1.8rem;
            }

            .top-bar {
                flex-direction: column;
            }

            .nav-btn {
                width: 100%;
                justify-content: center;
            }

            .left-panel, .right-panel {
                padding: 20px;
            }

            .panel-title {
                font-size: 1.4rem;
            }

            .form-actions {
                flex-direction: column;
            }

            .admin-table {
                font-size: 0.85rem;
            }

            .admin-table th, .admin-table td {
                padding: 10px;
            }
        }

        .hidden {
            display: none;
        }
    </style>
</head>
<body>
<div class="dashboard-container">
    <?php require_once '../inc/dashboard_sidebar.php'; ?>
    
    <div class="main-content">
        <button class="sidebar-toggle" onclick="toggleSidebar()">☰ Menu</button>
    <div class="container">
        <!-- Header -->
        <div class="dashboard-header">
            <h1><i class="bi bi-people-fill"></i> Admin Management</h1>
            <p>Manage admin users and their permissions across the university hub</p>
        </div>

        <!-- Top Bar -->
        <div class="top-bar">
            <button class="nav-btn" id="showListBtn" onclick="showAdminList()">
                <i class="bi bi-list-ul"></i>
                List of Admins
            </button>
        </div>

        <!-- Alert Messages -->
        <div id="alertContainer"></div>

        <!-- Main Layout -->
        <div class="main-layout">
            <!-- Left Panel -->
            <div class="left-panel">
                <h2 class="panel-title">
                    <i class="bi bi-search"></i>
                    Search & Manage
                </h2>

                <!-- Search Section -->
                <div class="search-section">
                    <input 
                        type="text" 
                        class="search-input" 
                        id="searchInput" 
                        placeholder="Search admins..."
                        oninput="searchAdmins(this.value)"
                    >
                </div>

                <!-- Add Admin Form -->
                <div class="form-section" id="addFormSection">
                    <h3><i class="bi bi-plus-circle"></i> Add New Admin</h3>
                    <form id="adminForm">
                        <input type="hidden" id="adminId" name="admin_id">
                        
                        <div class="form-group">
                            <label class="form-label">Username</label>
                            <input 
                                type="text" 
                                class="form-input" 
                                id="username" 
                                name="admin_name" 
                                placeholder="Enter username"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input 
                                type="password" 
                                class="form-input" 
                                id="password" 
                                name="admin_pass" 
                                placeholder="Enter password"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">Role</label>
                            <select class="form-select" id="role" name="role" required onchange="toggleCompanyField()">
                                <option value="">Select Role</option>
                                <option value="superadmin" style="background: #fee2e2; font-weight: bold;"> Super Admin (Full Access)</option>
                                <option value="job_manager">Job Manager</option>
                                <option value="schedule_manager">Schedule Manager</option>
                                <option value="event_manager">Event Manager</option>
                                <option value="contest_manager">Contest Manager</option>
                                <option value="poll_manager">Poll Manager</option>

                                
                                
                            </select>
                            <small class="text-muted" style="display: block; margin-top: 5px; font-size: 0.85rem;">
                                   Super Admin has access to all modules and can manage other admins.
                            </small>
                        </div>

                        <div class="form-group" id="companyFieldGroup" style="display: none;">
                            <label class="form-label">Company Name <span style="color: #06b6d4;">(Required for Job Manager)</span></label>
                            <input 
                                type="text" 
                                class="form-input" 
                                id="companyName" 
                                name="company_name" 
                                placeholder="Enter company name"
                            >
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-submit">
                                <i class="bi bi-check-circle"></i> Add Admin
                            </button>
                            <button type="button" class="btn-cancel hidden" id="cancelBtn" onclick="cancelEdit()">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right Panel -->
            <div class="right-panel" id="rightPanel">
                <div class="empty-state">
                    <i class="bi bi-hand-index"></i>
                    <p>Click "List of Admins" to view all administrators</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-content">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <h3>Are you sure?</h3>
            <p>Do you really want to remove this admin? This action cannot be undone.</p>
            <div class="modal-actions">
                <button class="btn-confirm" onclick="confirmDelete()">Yes, Delete</button>
                <button class="btn-modal-cancel" onclick="closeDeleteModal()">Cancel</button>
            </div>
        </div>
    </div>

    <script>
        let adminToDelete = null;
        let isEditMode = false;

        // Toggle company field based on role selection
        function toggleCompanyField() {
            const roleSelect = document.getElementById('role');
            const companyFieldGroup = document.getElementById('companyFieldGroup');
            const companyInput = document.getElementById('companyName');
            
            if (roleSelect.value === 'job_manager') {
                companyFieldGroup.style.display = 'block';
                companyInput.required = true;
            } else {
                companyFieldGroup.style.display = 'none';
                companyInput.required = false;
                companyInput.value = ''; // Clear the field
            }
        }

        // Show admin list
        function showAdminList() {
            loadAdmins();
        }

        // Load admins
        function loadAdmins(searchTerm = '') {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'ajax/admin_management.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                if (this.status === 200) {
                    document.getElementById('rightPanel').innerHTML = this.responseText;
                }
            };

            xhr.send('get_admins=1&search=' + encodeURIComponent(searchTerm));
        }

        // Search admins
        function searchAdmins(searchTerm) {
            if (document.querySelector('.admin-table')) {
                loadAdmins(searchTerm);
            }
        }

        // Form submission
        document.getElementById('adminForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const adminId = document.getElementById('adminId').value;

            if (adminId) {
                formData.append('edit_admin', '1');
            } else {
                formData.append('add_admin', '1');
            }

            
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'ajax/admin_management.php', true);

            xhr.onload = function() {
                try {
                    const response = JSON.parse(this.responseText);
                    if (response.success) {
                        showAlert('success', adminId ? 'Admin updated successfully!' : 'Admin added successfully!');
                        document.getElementById('adminForm').reset();
                        document.getElementById('adminId').value = '';
                        document.getElementById('cancelBtn').classList.add('hidden');
                        document.querySelector('.form-section h3').innerHTML = '<i class="bi bi-plus-circle"></i> Add New Admin';
                        document.querySelector('.btn-submit').innerHTML = '<i class="bi bi-check-circle"></i> Add Admin';
                        isEditMode = false;
                        
                        // Reload list if visible
                        if (document.querySelector('.admin-table')) {
                            loadAdmins();
                        }
                    } else {
                        showAlert('error', response.message || 'Failed to save admin');
                    }
                } catch (e) {
                    console.error('Parse error:', e, this.responseText);
                    showAlert('error', 'An error occurred while processing the request');
                }
            };
            
            xhr.onerror = function() {
                showAlert('error', 'Network error occurred');
            };
            
            xhr.send(formData);
        });

        // Edit admin
        function editAdmin(id, username, role, companyName = '') {
            document.getElementById('adminId').value = id;
            document.getElementById('username').value = username;
            document.getElementById('role').value = role;
            document.getElementById('companyName').value = companyName;
            document.getElementById('password').value = '';
            document.getElementById('password').placeholder = 'Leave blank to keep current password';
            document.getElementById('password').removeAttribute('required');
            
            // Show/hide company field based on role
            toggleCompanyField();
            
            document.querySelector('.form-section h3').innerHTML = '<i class="bi bi-pencil-square"></i> Edit Admin';
            document.querySelector('.btn-submit').innerHTML = '<i class="bi bi-check-circle"></i> Update Admin';
            document.getElementById('cancelBtn').classList.remove('hidden');
            
            isEditMode = true;
            
            // Scroll to form
            document.querySelector('.left-panel').scrollIntoView({ behavior: 'smooth' });
        }

        // Cancel edit
        function cancelEdit() {
            document.getElementById('adminForm').reset();
            document.getElementById('adminId').value = '';
            document.getElementById('companyName').value = '';
            document.getElementById('password').placeholder = 'Enter password';
            document.getElementById('password').setAttribute('required', 'required');
            document.getElementById('cancelBtn').classList.add('hidden');
            document.getElementById('companyFieldGroup').style.display = 'none';
            document.querySelector('.form-section h3').innerHTML = '<i class="bi bi-plus-circle"></i> Add New Admin';
            document.querySelector('.btn-submit').innerHTML = '<i class="bi bi-check-circle"></i> Add Admin';
            isEditMode = false;
        }

        // Delete admin
        function deleteAdmin(id) {
            adminToDelete = id;
            document.getElementById('deleteModal').classList.add('active');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('active');
            adminToDelete = null;
        }

        function confirmDelete() {
            if (!adminToDelete) return;
            
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'ajax/admin_management.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            xhr.onload = function() {
                try {
                    const response = JSON.parse(this.responseText);
                    if (response.success) {
                        showAlert('success', 'Admin deleted successfully!');
                        loadAdmins();
                        closeDeleteModal();
                    } else {
                        showAlert('error', response.message || 'Failed to delete admin');
                        closeDeleteModal();
                    }
                } catch (e) {
                    showAlert('error', 'An error occurred');
                    closeDeleteModal();
                }
            };
            
            xhr.send('delete_admin=1&admin_id=' + adminToDelete);
        }

        // Show alert
        function showAlert(type, message) {
            const alertContainer = document.getElementById('alertContainer');
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-' + type;
            alertDiv.innerHTML = `
                <i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-circle-fill'}"></i>
                <span>${message}</span>
            `;
            
            alertContainer.innerHTML = '';
            alertContainer.appendChild(alertDiv);
            
            setTimeout(() => {
                alertDiv.remove();
            }, 5000);
            
            // Scroll to alert
            alertContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        // Close modal on overlay click
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });

        // PHP Session Messages
        <?php if (isset($_SESSION['success_message'])): ?>
            showAlert('success', '<?php echo addslashes($_SESSION['success_message']); ?>');
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            showAlert('error', '<?php echo addslashes($_SESSION['error_message']); ?>');
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>
    </script>
    </div> <!-- Close main-content -->
</div> <!-- Close dashboard-container -->
</body>
</html>
