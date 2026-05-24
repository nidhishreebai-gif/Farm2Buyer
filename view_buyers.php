<?php
$pageTitle = 'Registered buyers';
include 'db.php';
include 'includes/header.php';

$result = mysqli_query($conn, "SELECT buyer_id, name, phone, location FROM buyer ORDER BY buyer_id DESC");
$queryError = $result ? '' : mysqli_error($conn);
$rowCount = $result ? mysqli_num_rows($result) : 0;
?>
<main class="main-wrap">
    <h1 class="page-title">Registered buyers</h1>
    <p class="page-lead">Everyone who has signed up as a buyer on FarmConnect.</p>

    <p class="form-actions" style="margin-bottom: 1.25rem;">
        <a class="btn btn--primary" href="buyer_register.php">Register new buyer</a>
        <a class="btn btn--secondary" href="view_farmers.php">View farmers</a>
        <a class="btn btn--ghost" href="index.php">Home</a>
    </p>

    <?php if ($queryError !== ''): ?>
        <div class="alert alert--error"><?php echo htmlspecialchars($queryError); ?></div>
    <?php elseif ($rowCount === 0): ?>
        <div class="card card--wide">
            <div class="empty-state">
                <p>No buyers registered yet.</p>
                <p style="margin-top: 1rem;">
                    <a class="btn btn--primary" href="buyer_register.php">Buyer register</a>
                </p>
            </div>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Buyer ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Location</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars((string) $row['buyer_id']); ?></td>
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
