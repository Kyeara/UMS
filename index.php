<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - User Portal</title>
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
        
        /* TODO: add user preferences for theme */
        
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
        
        .welcome-card {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border-radius: 24px;
            padding: 48px;
            color: white;
            text-align: center;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }
        
        /* removed pattern overlay - cleaner look */
        
        .welcome-card h1 {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 16px;
        }
        
        .welcome-card p {
            font-size: 18px;
            opacity: 0.9;
        }
        
        .user-info-card {
            background: white;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(226, 232, 240, 0.8);
            margin-bottom: 32px;
        }
        
        .user-info-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }
        
        .user-avatar {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: 600;
        }
        
        .user-details h2 {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
        }
        
        .user-details p {
            color: #64748b;
            font-size: 16px;
        }
        
        .user-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 24px;
            margin-top: 24px;
        }
        
        .stat-item {
            background: #f8fafc;
            border-radius: 16px;
            padding: 24px;
            text-align: center;
            border: 1px solid #e2e8f0;
        }
        
        .stat-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            margin: 0 auto 16px;
        }
        
        .stat-label {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        .stat-value {
            font-size: 20px;
            font-weight: 700;
            color: #1e293b;
        }
        
        .action-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-action {
            background: white;
            border: 2px solid #e2e8f0;
            color: #475569;
            padding: 16px 32px;
            border-radius: 16px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .btn-action:hover {
            border-color: #4f46e5;
            color: #4f46e5;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.15);
        }
        
        .btn-admin {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            border-color: transparent;
        }
        
        .btn-admin:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3);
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
        
        .badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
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
        
        @media (max-width: 768px) {
            .main-container {
                padding: 24px 16px;
            }
            
            .welcome-card {
                padding: 32px 24px;
            }
            
            .welcome-card h1 {
                font-size: 28px;
            }
            
            .user-info-card {
                padding: 24px;
            }
            
            .user-stats {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn-action {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <a href="#" class="navbar-brand">
                <i class="fas fa-shield-alt"></i>
                User Portal
            </a>
            <div class="navbar-actions">
                <button class="btn-logout" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i>
                    Sign Out
                </button>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="welcome-card">
            <h1><i class="fas fa-home"></i> Welcome to Your Dashboard</h1>
            <p>Manage your account and explore the platform</p>
        </div>

        <div id="loading" class="loading-container">
            <div class="loading-spinner"></div>
        </div>

        <div id="userContent" style="display: none;">
            <div class="user-info-card">
                <div class="user-info-header">
                    <div class="user-avatar" id="userAvatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="user-details">
                        <h2 id="userGreeting">Hello there!</h2>
                        <p id="userFullName">Loading user information...</p>
                    </div>
                </div>

                <div class="user-stats">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="stat-label">Username</div>
                        <div class="stat-value" id="statUsername">-</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="stat-label">Account Type</div>
                        <div class="stat-value" id="statAccountType">-</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <div class="stat-label">Member Since</div>
                        <div class="stat-value" id="statMemberSince">-</div>
                    </div>
                </div>
            </div>

            <div class="action-buttons">
                <a href="#" id="adminPanel" class="btn-action btn-admin" style="display: none;">
                    <i class="fas fa-cog"></i>
                    Admin Panel
                </a>
                <button class="btn-action" onclick="refreshUserInfo()">
                    <i class="fas fa-sync-alt"></i>
                    Refresh Info
                </button>
            </div>
        </div>
    </div>

    <script>
        let currentUser = null;
        
        async function checkAuthAndLoadUser() {
            try {
                const response = await fetch('api.php?action=check_auth');
                const data = await response.json();
                
                if (data.success) {
                    currentUser = data.user;
                    loadUserInfo();
                } else {
                    window.location.href = 'login.php';
                }
            } catch (error) {
                window.location.href = 'login.php';
            }
        }
        
        async function loadUserInfo() {
            if (!currentUser) {
                window.location.href = 'login.php';
                return;
            }
            
            try {
                const response = await fetch('api.php?action=get_user_info');
                const data = await response.json();
                
                if (data.success) {
                    displayUserInfo(data.user);
                } else {
                    // fallback
                    displayUserInfo({
                        username: currentUser.username,
                        firstname: 'User',
                        lastname: 'Name',
                        is_admin: currentUser.is_admin,
                        date_added: new Date().toISOString()
                    });
                }
            } catch (error) {
                // fallback
                displayUserInfo({
                    username: currentUser.username,
                    firstname: 'User',
                    lastname: 'Name',
                    is_admin: currentUser.is_admin,
                    date_added: new Date().toISOString()
                });
            }
        }
        
        function displayUserInfo(user) {
            // Update greeting and avatar
            const firstInitial = user.firstname ? user.firstname.charAt(0).toUpperCase() : 'U';
            document.getElementById('userAvatar').textContent = firstInitial;
            document.getElementById('userGreeting').textContent = `Hello, ${user.firstname || 'User'}!`;
            document.getElementById('userFullName').textContent = `${user.firstname || 'User'} ${user.lastname || 'Name'}`;
            
            // Update stats
            document.getElementById('statUsername').textContent = user.username;
            
            const accountType = user.is_admin ? 'Administrator' : 'Regular User';
            const badgeClass = user.is_admin ? 'badge-admin' : 'badge-user';
            document.getElementById('statAccountType').innerHTML = `<span class="badge ${badgeClass}">${accountType}</span>`;
            
            const memberSince = new Date(user.date_added).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            document.getElementById('statMemberSince').textContent = memberSince;
            
            // Show admin panel if user is admin
            if (user.is_admin) {
                document.getElementById('adminPanel').style.display = 'flex';
                document.getElementById('adminPanel').href = 'all_users.php';
            }
            
            // Hide loading and show content
            document.getElementById('loading').style.display = 'none';
            document.getElementById('userContent').style.display = 'block';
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
        
        function refreshUserInfo() {
            document.getElementById('loading').style.display = 'flex';
            document.getElementById('userContent').style.display = 'none';
            checkAuthAndLoadUser();
        }
        
        window.addEventListener('load', checkAuthAndLoadUser);
    </script>
</body>
</html>
