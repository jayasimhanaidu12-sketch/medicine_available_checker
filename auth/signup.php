<?php
include '../config/db.php';
include '../includes/header.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    
    // Check if username or email exists
    $check = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $check->execute([$username, $email]);
    
    if($check->rowCount() > 0) {
        $error = "Username or email already exists!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, name, phone) VALUES (?, ?, ?, ?, ?)");
        if($stmt->execute([$username, $email, $password, $name, $phone])) {
            $success = "Account created successfully! You can now login.";
        } else {
            $error = "Error creating account. Please try again.";
        }
    }
}
?>

<div class="container">
    <div class="main-content" style="max-width: 500px; margin: 0 auto;">
        <h1 style="text-align: center;">Sign Up</h1>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div>
                <label>Full Name:</label>
                <input type="text" name="name" required>
            </div>
            
            <div>
                <label>Username:</label>
                <input type="text" name="username" required>
            </div>
            
            <div>
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>
            
            <div>
                <label>Phone:</label>
                <input type="tel" name="phone">
            </div>
            
            <div>
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>
            
            <button type="submit" style="width: 100%;">Sign Up</button>
        </form>
        
        <p style="text-align: center; margin-top: 20px;">
            Already have an account? <a href="login.php">Login here</a>
        </p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>