<?php
$pageTitle = 'Registered farmers';
include 'db.php';
include 'includes/header.php';

$result = mysqli_query($conn, "SELECT farmer_id, name, phone, location FROM farmer ORDER BY farmer_id DESC");
$queryError = $result ? '' : mysqli_error($conn);
$rowCount = $result ? mysqli_num_rows($result) : 0;
?>
<main class="main-wrap">
    <h1 class="page-title">Registered farmers</h1>
    <p class="page-lead">Everyone who has signed up as a farmer on FarmConnect.</p>

    <p class="form-actions" style="margin-bottom: 1.25rem;">
        <a class="btn btn--primary" href="farmer_register.php">Register new farmer</a>
        <a class="btn btn--secondary" href="view_buyers.php">View buyers</a>
        <a class="btn btn--ghost" href="index.php">Home</a>
    </p>

    <?php if ($queryError !== ''): ?>
        <div class="alert alert--error"><?php echo htmlspecialchars($queryError); ?></div>
    <?php elseif ($rowCount === 0): ?>
        <div class="card card--wide">
            <div class="empty-state">
                <p>No farmers registered yet.</p>
                <p style="margin-top: 1rem;">
                    <a class="btn btn--primary" href="farmer_register.php">Farmer register</a>
                </p>
            </div>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Farmer ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Location</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars((string) $row['farmer_id']); ?></td>
                            <td><?php echo htmlspecialchars((string) $row['name']); ?></td>
                            <td><?php echo htmlspecialchars((string) $row['phone']); ?></td>
                            <td><?php echo htmlspecialchars((string) $row['location']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
<?php include 'includes/footer.php'; ?>
