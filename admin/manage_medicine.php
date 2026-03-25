<?php
include '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/auth_check.php';

requireAdmin();

// Handle delete
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM medicines WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manage_medicine.php");
    exit();
}

$medicines = $pdo->query("SELECT * FROM medicines ORDER BY name")->fetchAll();
?>

<div class="container">
    <div class="main-content">
        <h1>Manage Medicines</h1>
        
        <a href="add_medicine.php" class="btn">Add New Medicine</a>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Composition</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($medicines as $medicine): ?>
                <tr>
                    <td><?php echo $medicine['id']; ?></td>
                    <td><?php echo htmlspecialchars($medicine['name']); ?></td>
                    <td><?php echo htmlspecialchars($medicine['composition']); ?></td>
                    <td>₹<?php echo $medicine['price']; ?></td>
                    <td><?php echo $medicine['stock']; ?></td>
                    <td>
                        <a href="edit_medicine.php?id=<?php echo $medicine['id']; ?>" 
                           style="background: #28a745; color: white; padding: 5px 10px; 
                                  text-decoration: none; border-radius: 3px;">Edit</a>
                        <a href="?delete=<?php echo $medicine['id']; ?>" 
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