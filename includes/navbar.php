<nav style="background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); padding: 10px 0;">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
        <div class="logo">
            <h2 style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                       -webkit-background-clip: text; 
                       -webkit-text-fill-color: transparent;">
                Medicine Management System
            </h2>
        </div>
        <div class="nav-links">
            <a href="index.php" style="text-decoration: none; color: #333; margin: 0 15px;">Home</a>
            <a href="pages/search.php" style="text-decoration: none; color: #333; margin: 0 15px;">Search Medicines</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" style="text-decoration: none; color: #333; margin: 0 15px;">Dashboard</a>
                <a href="pages/profile.php" style="text-decoration: none; color: #333; margin: 0 15px;">Profile</a>
                <?php if(isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1): ?>
                    <a href="admin/admin_dashboard.php" style="text-decoration: none; color: #333; margin: 0 15px;">Admin Panel</a>
                <?php endif; ?>
                <a href="auth/logout.php" style="text-decoration: none; color: #ff4757; margin: 0 15px;">Logout</a>
            <?php else: ?>
                <a href="auth/login.php" style="text-decoration: none; color: #333; margin: 0 15px;">Login</a>
                <a href="auth/signup.php" style="text-decoration: none; color: #333; margin: 0 15px;">Sign Up</a>
            <?php endif; ?>
        </div>
    </div>
</nav>