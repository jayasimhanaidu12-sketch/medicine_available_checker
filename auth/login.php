<?php
include '../config/db.php';
include '../includes/header.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();
    
    if($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['is_admin'] = $user['is_admin'];
        
        header("Location: ../dashboard.php");
        exit();
    } else {
        $error = "Invalid username/email or password!";
    }
}
?>

<div class="container">
    <div class="main-content" style="max-width: 500px; margin: 0 auto;">
        <h1 style="text-align: center;">Login</h1>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div>
                <label>Username or Email:</label>
                <input type="text" name="username" required>
            </div>
            
            <div>
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>
            
            <button type="submit" style="width: 100%;">Login</button>
        </form>
        
        <p style="text-align: center; margin-top: 20px;">
            Don't have an account? <a href="signup.php">Sign up here</a>
        </p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>