<?php
include '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/auth_check.php';

requireAdmin();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $composition = $_POST['composition'];
    $manufacturer = $_POST['manufacturer'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $uses = $_POST['uses'];
    $side_effects = $_POST['side_effects'];
    
    $stmt = $pdo->prepare("INSERT INTO medicines (name, composition, manufacturer, price, stock, category, description, uses, side_effects) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    if($stmt->execute([$name, $composition, $manufacturer, $price, $stock, $category, $description, $uses, $side_effects])) {
        $success = "Medicine added successfully!";
    } else {
        $error = "Error adding medicine.";
    }
}
?>

<div class="container">
    <div class="main-content">
        <h1>Add New Medicine</h1>
        
        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div>
                <label>Medicine Name:</label>
                <input type="text" name="name" required>
            </div>
            
            <div>
                <label>Composition:</label>
                <input type="text" name="composition" required>
            </div>
            
            <div>
                <label>Manufacturer:</label>
                <input type="text" name="manufacturer" required>
            </div>
            
            <div>
                <label>Price (₹):</label>
                <input type="number" step="0.01" name="price" required>
            </div>
            
            <div>
                <label>Stock:</label>
                <input type="number" name="stock" required>
            </div>
            
            <div>
                <label>Category:</label>
                <input type="text" name="category">
            </div>
            
            <div>
                <label>Description:</label>
                <textarea name="description" rows="3"></textarea>
            </div>
            
            <div>
                <label>Uses:</label>
                <textarea name="uses" rows="3"></textarea>
            </div>
            
            <div>
                <label>Side Effects:</label>
                <textarea name="side_effects" rows="3"></textarea>
            </div>
            
            <button type="submit">Add Medicine</button>
            <a href="admin_dashboard.php" class="btn" style="background: #666;">Cancel</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>