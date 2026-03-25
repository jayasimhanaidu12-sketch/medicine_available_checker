<?php
include 'config/db.php';
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/auth_check.php';

requireLogin();
?>

<div class="container">
    <div class="main-content">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h1>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 30px;">
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                        color: white; padding: 20px; border-radius: 10px;">
                <h3>Quick Actions</h3>
                <a href="pages/search.php" style="color: white; display: block; margin: 10px 0;">🔍 Search Medicines</a>
                <a href="pages/pharmacy.php" style="color: white; display: block; margin: 10px 0;">🏪 Find Pharmacies</a>
                <a href="pages/profile.php" style="color: white; display: block; margin: 10px 0;">👤 Edit Profile</a>
            </div>
            
            <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
                <h3>Recent Activity</h3>
                <p>Your recent searches and orders will appear here.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>