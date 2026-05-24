<?php
$pageTitle = 'View crops';
include 'db.php';
include 'includes/header.php';

$result = mysqli_query($conn, "SELECT * FROM crop ORDER BY crop_id DESC");
$queryError = $result ? '' : mysqli_error($conn);
$rowCount = $result ? mysqli_num_rows($result) : 0;
?>
<main class="main-wrap">
    <h1 class="page-title">Available crops</h1>
    <p class="page-lead">All listings on the marketplace. Remove a row when a crop is no longer for sale.</p>

    <p class="form-actions" style="margin-bottom: 1.25rem;">
        <a class="btn btn--primary" href="add_crop.php">Add another crop</a>
        <a class="btn btn--secondary" href="index.php">Home</a>
    </p>

    <?php if ($queryError !== ''): ?>
        <div class="alert alert--error"><?php echo htmlspecialchars($queryError); ?></div>
    <?php elseif ($rowCount === 0): ?>
        <div class="card card--wide">
            <div class="empty-state">
                <p>No crops listed yet. Use <strong>Add crop</strong> to create your first listing.</p>
                <p style="margin-top: 1rem;">
                    <a class="btn btn--primary" href="add_crop.php">Add crop</a>
                </p>
            </div>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Crop ID</th>
                        <th>Farmer ID</th>
                        <th>Crop name</th>
                        <th>Qty (kg)</th>
                        <th>Price / kg</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    mysqli_data_seek($result, 0);
                    while ($row = mysqli_fetch_assoc($result)) {
                        $id = (int) $row['crop_id'];
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars((string) $row['crop_id']); ?></td>
                            <td><?php echo htmlspecialchars((string) $row['farmer_id']); ?></td>
                            <td><?php echo htmlspecialchars((string) $row['crop_name']); ?></td>
                            <td><?php echo htmlspecialchars((string) $row['quantity']); ?></td>
                            <td><?php echo htmlspecialchars((string) $row['price_per_kg']); ?></td>
                            <td><?php echo htmlspecialchars((string) $row['location']); ?></td>
                            <td><?php echo htmlspecialchars((string) $row['status']); ?></td>
                            <td class="cell-actions">
                                <a class="btn btn--danger" href="delete_crop.php?id=<?php echo $id; ?>" onclick="return confirm('Delete this crop listing?');">Delete</a>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
<?php include 'includes/footer.php'; ?>
