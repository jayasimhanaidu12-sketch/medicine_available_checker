<?php
include '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/auth_check.php';

requireAdmin();

// Handle delete
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manage_users.php");
    exit();
}

// Handle make admin
if(isset($_GET['make_admin'])) {
    $id = $_GET['make_admin'];
    $stmt = $pdo->prepare("UPDATE users SET is_admin = 1 WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manage_users.php");
    exit();
}

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>

<div class="container">
    <div class="main-content">
        <h1>Manage Users</h1>
        
         <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $user): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['phone']); ?></td>
                    <td><?php echo $user['is_admin'] ? 'Admin' : 'User'; ?></td>
                    <td>
                        <?php if(!$user['is_admin']): ?>
                            <a href="?make_admin=<?php echo $user['id']; ?>" 
                               style="background: #28a745; color: white; padding: 5px 10px; 
                                      text-decoration: none; border-radius: 3px;">Make Admin</a>
                        <?php endif; ?>
                        <a href="?delete=<?php echo $user['id']; ?>" 
                           onclick="return confirm('Are you sure?')"
                           style="background: #dc3545; color: white; padding: 5px 10px; 
                                  text-decoration: none; border-radius: 3px;">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>