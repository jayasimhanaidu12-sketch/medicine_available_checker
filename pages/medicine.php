<?php
include '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

$medicine_id = isset($_GET['id']) ? $_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM medicines WHERE id = ?");
$stmt->execute([$medicine_id]);
$medicine = $stmt->fetch();

if(!$medicine) {
    header("Location: search.php");
    exit();
}
?>

<div class="container">
    <div class="main-content">
        <h1><?php echo htmlspecialchars($medicine['name']); ?></h1>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            <div>
                <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
                    <h3>Medicine Details</h3>
                    <p><strong>Composition:</strong> <?php echo htmlspecialchars($medicine['composition']); ?></p>
                    <p><strong>Manufacturer:</strong> <?php echo htmlspecialchars($medicine['manufacturer']); ?></p>
                    <p><strong>Price:</strong> ₹<?php echo $medicine['price']; ?></p>
                    <p><strong>Stock:</strong> <?php echo $medicine['stock']; ?> units</p>
                    <p><strong>Category:</strong> <?php echo htmlspecialchars($medicine['category']); ?></p>
                </div>
            </div>
            
            <div>
                <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
                    <h3>Description</h3>
                    <p><?php echo htmlspecialchars($medicine['description']); ?></p>
                    
                    <h3 style="margin-top: 20px;">Uses</h3>
                    <p><?php echo htmlspecialchars($medicine['uses']); ?></p>
                    
                    <h3 style="margin-top: 20px;">Side Effects</h3>
                    <p><?php echo htmlspecialchars($medicine['side_effects']); ?></p>
                </div>
            </div>
        </div>
        
        <div style="margin-top: 30px; text-align: center;">
            <a href="pharmacy.php?medicine=<?php echo $medicine['id']; ?>" class="btn">Find Nearby Pharmacies</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>