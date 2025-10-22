<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            color: #1e293b;
        }
        
        /* TODO: maybe add admin-specific themes later */
        
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            padding: 16px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .navbar-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .navbar-brand {
            font-size: 24px;
            font-weight: 700;
            color: #4f46e5;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .navbar-brand i {
            font-size: 28px;
        }
        
        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .btn-nav {
            background: white;
            border: 2px solid #e2e8f0;
            color: #475569;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-nav:hover {
            border-color: #4f46e5;
            color: #4f46e5;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.15);
        }
        
        .btn-logout {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
        }
        
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 24px;
        }
        
        .page-header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border-radius: 24px;
            padding: 48px;
            color: white;
            text-align: center;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }
        
        /* removed texture pattern - was distracting */
        
        .page-header h1 {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 16px;
        }
        
        .page-header p {
            font-size: 18px;
            opacity: 0.9;
        }
        
        .header-actions {
            position: absolute;
            top: 24px;
            right: 24px;
            z-index: 2;
        }
        
        .btn-add-user {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-add-user:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
        }
        
        .search-card {
            background: white;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(226, 232, 240, 0.8);
            margin-bottom: 32px;
        }
        
        .search-container {
            display: flex;
            gap: 16px;
            align-items: center;
        }
        
        .search-input {
            flex: 1;
            padding: 16px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 16px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            background: #fafafa;
        }
        
        .search-input:focus {
            outline: none;
            border-color: #4f46e5;
            background: white;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        
        .search-icon {
            color: #64748b;
            font-size: 20px;
        }
        
        .btn-refresh {
            background: white;
            border: 2px solid #e2e8f0;
            color: #475569;
            padding: 16px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-refresh:hover {
            border-color: #4f46e5;
            color: #4f46e5;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.15);
        }
        
        .table-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(226, 232, 240, 0.8);
            overflow: hidden;
        }
        
        .table-header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            padding: 24px 32px;
        }
        
        .table-header h3 {
            font-size: 20px;
            font-weight: 700;
            margin: 0;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        .users-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .users-table th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 20px 24px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .users-table td {
            padding: 20px 24px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 15px;
            color: #1e293b;
        }
        
        .users-table tr:hover {
            background: #f8fafc;
        }
        
        .users-table tr:last-child td {
            border-bottom: none;
        }
        
        .badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .badge-admin {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }
        
        .badge-user {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }
        
        .loading-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 400px;
        }
        
        .loading-spinner {
            width: 48px;
            height: 48px;
            border: 4px solid #e2e8f0;
            border-top: 4px solid #4f46e5;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .no-users {
            text-align: center;
            padding: 80px 32px;
            color: #64748b;
        }
        
        .no-users i {
            font-size: 64px;
            margin-bottom: 24px;
            color: #cbd5e1;
        }
        
        .no-users h3 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 12px;
            color: #475569;
        }
        
        .no-users p {
            font-size: 16px;
            color: #64748b;
        }
        
        /* Modal Styles */
        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .modal-header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            border-radius: 20px 20px 0 0;
            padding: 24px 32px;
            border-bottom: none;
        }
        
        .modal-title {
            font-size: 20px;
            font-weight: 700;
            margin: 0;
        }
        
        .btn-close-white {
            filter: invert(1);
        }
        
        .modal-body {
            padding: 32px;
        }
        
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 8px;
        }
        
        .form-input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 16px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            background: #fafafa;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #4f46e5;
            background: white;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        
        .password-container {
            position: relative;
        }
        
        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6b7280;
            cursor: pointer;
            padding: 8px;
            border-radius: 6px;
            transition: all 0.2s ease;
        }
        
        .password-toggle:hover {
            color: #4f46e5;
            background: #f3f4f6;
        }
        
        .password-indicator {
            font-size: 12px;
            margin-top: 8px;
            font-weight: 500;
            display: none;
        }
        
        .password-match {
            color: #10b981;
        }
        
        .password-mismatch {
            color: #ef4444;
        }
        
        .form-check {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .form-check-input {
            width: 20px;
            height: 20px;
            border-radius: 6px;
            border: 2px solid #d1d5db;
        }
        
        .form-check-input:checked {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }
        
        .form-check-label {
            font-size: 14px;
            font-weight: 500;
            color: #374151;
            margin: 0;
        }
        
        .modal-footer {
            padding: 24px 32px;
            border-top: 1px solid #e5e7eb;
            background: #f8fafc;
            border-radius: 0 0 20px 20px;
        }
        
        .btn-modal {
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
        }
        
        .btn-secondary {
            background: #6b7280;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #4b5563;
            transform: translateY(-2px);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3);
        }
        
        .loading-spinner-small {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-right: 8px;
        }
        
        .btn-loading .loading-spinner-small {
            display: inline-block;
        }
        
        .btn-loading {
            pointer-events: none;
            opacity: 0.8;
        }
        
        @media (max-width: 768px) {
            .main-container {
                padding: 24px 16px;
            }
            
            .page-header {
                padding: 32px 24px;
            }
            
            .page-header h1 {
                font-size: 28px;
            }
            
            .header-actions {
                position: static;
                margin-top: 24px;
            }
            
            .search-container {
                flex-direction: column;
            }
            
            .search-card {
                padding: 24px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .users-table th,
            .users-table td {
                padding: 16px 12px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <a href="index.php" class="navbar-brand">
                <i class="fas fa-shield-alt"></i>
                User Portal
            </a>
            <div class="navbar-actions">
                <a href="index.php" class="btn-nav">
                    <i class="fas fa-home"></i>
                    Dashboard
                </a>
                <button class="btn-logout" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i>
                    Sign Out
                </button>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="page-header">
            <div class="header-actions">
                <button class="btn-add-user" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="fas fa-user-plus"></i>
                    Add New User
                </button>
            </div>
            <h1><i class="fas fa-users-cog"></i> User Management</h1>
            <p>Manage all system users and their permissions</p>
        </div>

        <div class="search-card">
            <div class="search-container">
                <div style="flex: 1; position: relative;">
                    <i class="fas fa-search search-icon" style="position: absolute; left: 20px; top: 50%; transform: translateY(-50%);"></i>
                    <input type="text" class="search-input" id="searchInput" placeholder="Search users by username, first name, or last name..." style="padding-left: 50px;">
                </div>
                <button class="btn-refresh" onclick="refreshUsers()">
                    <i class="fas fa-sync-alt"></i>
                    Refresh
                </button>
            </div>
        </div>

        <div class="table-card">
            <div class="table-header">
                <h3><i class="fas fa-table"></i> Users List</h3>
            </div>
            
            <div id="loading" class="loading-container">
                <div class="loading-spinner"></div>
            </div>
            
            <div id="usersTable" style="display: none;">
                <div class="table-container">
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Account Type</th>
                                <th>Date Added</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div id="noUsers" class="no-users" style="display: none;">
                <i class="fas fa-users"></i>
                <h3>No users found</h3>
                <p>Try adjusting your search criteria or add a new user.</p>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-plus"></i> Add New User
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addUserForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="addFirstname" class="form-label">
                                    <i class="fas fa-user"></i> First Name
                                </label>
                                <input type="text" class="form-input" id="addFirstname" name="firstname" placeholder="Enter first name" required>
                            </div>
                            <div class="form-group">
                                <label for="addLastname" class="form-label">
                                    <i class="fas fa-user"></i> Last Name
                                </label>
                                <input type="text" class="form-input" id="addLastname" name="lastname" placeholder="Enter last name" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="addUsername" class="form-label">
                                <i class="fas fa-at"></i> Username
                            </label>
                            <input type="text" class="form-input" id="addUsername" name="username" placeholder="Choose a username" required>
                        </div>
                        <div class="form-group">
                            <label for="addPassword" class="form-label">
                                <i class="fas fa-lock"></i> Password
                            </label>
                            <div class="password-container">
                                <input type="password" class="form-input" id="addPassword" name="password" placeholder="Create a password" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('addPassword', 'togglePassword1')">
                                    <i class="fas fa-eye" id="togglePassword1"></i>
                                </button>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="addConfirmPassword" class="form-label">
                                <i class="fas fa-lock"></i> Confirm Password
                            </label>
                            <div class="password-container">
                                <input type="password" class="form-input" id="addConfirmPassword" name="confirm_password" placeholder="Confirm your password" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('addConfirmPassword', 'togglePassword2')">
                                    <i class="fas fa-eye" id="togglePassword2"></i>
                                </button>
                            </div>
                            <div id="passwordMatchIndicator" class="password-indicator">
                                <i class="fas fa-check-circle"></i> Passwords match
                            </div>
                            <div id="passwordMismatchIndicator" class="password-indicator">
                                <i class="fas fa-times-circle"></i> Passwords do not match
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="addIsAdmin" name="is_admin">
                                <label class="form-check-label" for="addIsAdmin">
                                    <i class="fas fa-crown"></i> Administrator Account
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn-modal btn-primary" onclick="addUser()" id="addUserBtn">
                        <span class="loading-spinner-small"></span>
                        <i class="fas fa-user-plus"></i> Add User
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentUser = null;
        let allUsers = [];
        
        async function checkAuthAndLoadUsers() {
            try {
                const response = await fetch('api.php?action=check_auth');
                const data = await response.json();
                
                if (data.success && data.user.is_admin) {
                    currentUser = data.user;
                    loadUsers();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Access Denied',
                        text: 'You must be an administrator to access this page.',
                        confirmButtonColor: '#4f46e5'
                    }).then(() => {
                        window.location.href = 'index.php';
                    });
                }
            } catch (error) {
                window.location.href = 'login.php';
            }
        }
        
        async function loadUsers(searchTerm = '') {
            try {
                const url = searchTerm ? `api.php?action=get_users&search=${encodeURIComponent(searchTerm)}` : 'api.php?action=get_users';
                const response = await fetch(url);
                const data = await response.json();
                
                if (data.success) {
                    allUsers = data.users;
                    displayUsers(allUsers);
                } else {
                    console.error('Failed to load users:', data.message);
                }
            } catch (error) {
                console.error('Error loading users:', error);
            }
        }
        
        function displayUsers(users) {
            const tbody = document.getElementById('usersTableBody');
            const usersTable = document.getElementById('usersTable');
            const noUsers = document.getElementById('noUsers');
            const loading = document.getElementById('loading');
            
            loading.style.display = 'none';
            
            if (users.length === 0) {
                usersTable.style.display = 'none';
                noUsers.style.display = 'block';
                return;
            }
            
            noUsers.style.display = 'none';
            usersTable.style.display = 'block';
            
            tbody.innerHTML = users.map(user => `
                <tr>
                    <td><strong>${user.id}</strong></td>
                    <td><strong>${user.username}</strong></td>
                    <td>${user.firstname}</td>
                    <td>${user.lastname}</td>
                    <td>
                        <span class="badge ${user.is_admin ? 'badge-admin' : 'badge-user'}">
                            ${user.is_admin ? 'Administrator' : 'Regular User'}
                        </span>
                    </td>
                    <td>${new Date(user.date_added).toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric'
                    })}</td>
                </tr>
            `).join('');
        }
        
        // Search functionality
        let searchTimeout;
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.trim();
            
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                loadUsers(searchTerm);
            }, 300);
        });
        
        async function addUser() {
            const firstname = document.getElementById('addFirstname').value.trim();
            const lastname = document.getElementById('addLastname').value.trim();
            const username = document.getElementById('addUsername').value.trim();
            const password = document.getElementById('addPassword').value;
            const confirm_password = document.getElementById('addConfirmPassword').value;
            const is_admin = document.getElementById('addIsAdmin').checked;
            const addUserBtn = document.getElementById('addUserBtn');
            
            if (!firstname || !lastname || !username || !password || !confirm_password) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Information',
                    text: 'Please fill in all required fields',
                    confirmButtonColor: '#4f46e5'
                });
                return;
            }
            
            if (password.length < 8) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Password Too Short',
                    text: 'Password must be at least 8 characters long',
                    confirmButtonColor: '#4f46e5'
                });
                return;
            }
            
            if (password !== confirm_password) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Password Mismatch',
                    text: 'Passwords do not match',
                    confirmButtonColor: '#4f46e5'
                });
                return;
            }
            
            addUserBtn.classList.add('btn-loading');
            
            try {
                const response = await fetch('api.php?action=add_user', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        firstname: firstname,
                        lastname: lastname,
                        username: username,
                        password: password,
                        is_admin: is_admin
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'User Added!',
                        text: 'The user has been successfully added',
                        confirmButtonColor: '#4f46e5'
                    }).then(() => {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('addUserModal'));
                        modal.hide();
                        document.getElementById('addUserForm').reset();
                        loadUsers();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message,
                        confirmButtonColor: '#4f46e5'
                    });
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Connection Error',
                    text: 'Unable to connect. Please try again.',
                    confirmButtonColor: '#4f46e5'
                });
            } finally {
                addUserBtn.classList.remove('btn-loading');
            }
        }
        
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const toggleIcon = document.getElementById(iconId);
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                toggleIcon.className = 'fas fa-eye';
            }
        }
        
        // Password confirmation validation
        document.getElementById('addConfirmPassword').addEventListener('input', function() {
            const password = document.getElementById('addPassword').value;
            const confirmPassword = this.value;
            const matchIndicator = document.getElementById('passwordMatchIndicator');
            const mismatchIndicator = document.getElementById('passwordMismatchIndicator');
            
            if (confirmPassword.length === 0) {
                matchIndicator.style.display = 'none';
                mismatchIndicator.style.display = 'none';
                return;
            }
            
            if (password === confirmPassword) {
                matchIndicator.style.display = 'block';
                matchIndicator.className = 'password-indicator password-match';
                mismatchIndicator.style.display = 'none';
            } else {
                matchIndicator.style.display = 'none';
                mismatchIndicator.style.display = 'block';
                mismatchIndicator.className = 'password-indicator password-mismatch';
            }
        });
        
        document.getElementById('addPassword').addEventListener('input', function() {
            const confirmPassword = document.getElementById('addConfirmPassword').value;
            if (confirmPassword.length > 0) {
                document.getElementById('addConfirmPassword').dispatchEvent(new Event('input'));
            }
        });
        
        function refreshUsers() {
            document.getElementById('loading').style.display = 'flex';
            document.getElementById('usersTable').style.display = 'none';
            document.getElementById('noUsers').style.display = 'none';
            loadUsers();
        }
        
        async function logout() {
            try {
                const response = await fetch('api.php?action=logout');
                const data = await response.json();
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Signed Out',
                        text: 'You have been successfully signed out',
                        confirmButtonColor: '#4f46e5',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = 'login.php';
                    });
                }
            } catch (error) {
                window.location.href = 'login.php';
            }
        }
        
        document.getElementById('addUserModal').addEventListener('hidden.bs.modal', function() {
            document.getElementById('passwordMatchIndicator').style.display = 'none';
            document.getElementById('passwordMismatchIndicator').style.display = 'none';
        });
        
        window.addEventListener('load', checkAuthAndLoadUsers);
    </script>
</body>
</html>
