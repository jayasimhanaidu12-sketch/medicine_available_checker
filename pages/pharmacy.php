<?php
include '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

$pharmacies = $pdo->query("SELECT * FROM pharmacies ORDER BY name")->fetchAll();
?>

<div class="container">
    <div class="main-content">
        <h1>Find Pharmacies</h1>
        
        <div style="margin-bottom: 20px;">
            <input type="text" id="locationSearch" placeholder="Enter your location to find nearby pharmacies..." 
                   style="width: 100%; padding: 10px;">
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px;">
            <?php foreach($pharmacies as $pharmacy): ?>
            <div style="border: 1px solid #ddd; border-radius: 10px; padding: 20px;">
                <h3><?php echo htmlspecialchars($pharmacy['name']); ?></h3>
                <p><strong>Address:</strong> <?php echo htmlspecialchars($pharmacy['address']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($pharmacy['phone']); ?></p>
                <p><strong>Opening Hours:</strong> <?php echo htmlspecialchars($pharmacy['hours']); ?></p>
                <button onclick="showMap('<?php echo $pharmacy['latitude']; ?>', '<?php echo $pharmacy['longitude']; ?>')" 
                        class="btn">View on Map</button>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
function showMap(lat, lng) {
    alert("Map would show location at: " + lat + ", " + lng);
}
</script>

<?php include '../includes/footer.php'; ?>