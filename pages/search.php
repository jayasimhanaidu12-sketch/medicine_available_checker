<?php
include '../config/db.php';
include '../includes/header.php';
include '../includes/navbar.php';

$search_results = [];
$search_term = '';

if(isset($_GET['search'])) {
    $search_term = $_GET['search'];
    $stmt = $pdo->prepare("SELECT * FROM medicines WHERE name LIKE ? OR composition LIKE ? OR manufacturer LIKE ?");
    $stmt->execute(["%$search_term%", "%$search_term%", "%$search_term%"]);
    $search_results = $stmt->fetchAll();
}
?>

<div class="container">
    <div class="main-content">
        <h1>Search Medicines</h1>
        
        <form method="GET" action="" style="margin-bottom: 30px;">
            <div style="display: flex; gap: 10px;">
                <input type="text" name="search" placeholder="Search by medicine name, composition, or manufacturer..." 
                       value="<?php echo htmlspecialchars($search_term); ?>" 
                       style="flex: 1;">
                <button type="submit" style="padding: 10px 30px;">Search</button>
            </div>
        </form>
        
        <?php if($search_term): ?>
            <h2>Search Results for "<?php echo htmlspecialchars($search_term); ?>"</h2>
            <?php if(count($search_results) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Medicine Name</th>
                            <th>Composition</th>
                            <th>Manufacturer</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($search_results as $medicine): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($medicine['name']); ?></td>
                            <td><?php echo htmlspecialchars($medicine['composition']); ?></td>
                            <td><?php echo htmlspecialchars($medicine['manufacturer']); ?></td>
                            <td>₹<?php echo $medicine['price']; ?></td>
                            <td>
                                <a href="medicine.php?id=<?php echo $medicine['id']; ?>" 
                                   style="background: #667eea; color: white; padding: 5px 10px; 
                                          text-decoration: none; border-radius: 3px;">View</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-error">No medicines found matching your search.</div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>