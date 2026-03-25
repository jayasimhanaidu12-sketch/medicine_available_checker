<?php
include '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/auth_check.php';

requireAdmin();

// Get statistics
$total_medicines = $pdo->query("SELECT COUNT(*) FROM medicines")->fetchColumn();
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_pharmacies = $pdo->query("SELECT COUNT(*) FROM pharmacies")->fetchColumn();
?>

<div class="container">
    <div class="main-content">
        <h1>Admin Dashboard</h1>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 30px 0;">
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                        color: white; padding: 20px; border-radius: 10px; text-align: center;">
                <h2><?php echo $total_medicines; ?></h2>
                <p>Total Medicines</p>
            </div>
            
            <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); 
                        color: white; padding: 20px; border-radius: 10px; text-align: center;">
                <h2><?php echo $total_users; ?></h2>
                <p>Total Users</p>
            </div>
            
            <div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); 
                        color: white; padding: 20px; border-radius: 10px; text-align: center;">
                <h2><?php echo $total_pharmacies; ?></h2>
                <p>Total Pharmacies</p>
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
            <div>
                <h3>Quick Actions</h3>
                <a href="add_medicine.php" class="btn" style="display: block; text-align: center;">Add New Medicine</a>
                <a href="manage_medicine.php" class="btn" style="display: block; text-align: center;">Manage Medicines</a>
                <a href="manage_users.php" class="btn" style="display: block; text-align: center;">Manage Users</a>
            </div>
            
            <div>
                <h3>Recent Medicines</h3>
                <?php
                $recent = $pdo->query("SELECT * FROM medicines ORDER BY created_at DESC LIMIT 5");
                while($med = $recent->fetch()):
                ?>
                <div style="border-bottom: 1px solid #ddd; padding: 10px 0;">
                    <strong><?php echo htmlspecialchars($med['name']); ?></strong>
                    <span style="float: right;">₹<?php echo $med['price']; ?></span>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>