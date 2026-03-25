<?php
include '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/auth_check.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    
    $update_stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?");
    if($update_stmt->execute([$name, $email, $phone, $user_id])) {
        $_SESSION['name'] = $name;
        $success = "Profile updated successfully!";
    } else {
        $error = "Error updating profile.";
    }
}
?>

<div class="container">
    <div class="main-content">
        <h1>My Profile</h1>
        
        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div>
                <label>Name:</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
            </div>
            
            <div>
                <label>Email:</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            
            <div>
                <label>Phone:</label>
                <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
            </div>
            
            <div>
                <label>Username:</label>
                <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                <small style="color: #666;">Username cannot be changed</small>
            </div>
            
            <button type="submit">Update Profile</button>
        </form>
        
        <div style="margin-top: 30px;">
            <h3>Order History</h3>
            <p>Your order history will appear here.</p>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>