<?php
include 'db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header('Location: view_crops.php');
    exit;
}

$sql = "DELETE FROM crop WHERE crop_id=" . $id;

if (mysqli_query($conn, $sql)) {
    header('Location: view_crops.php');
    exit;
}

$pageTitle = 'Delete error';
include 'includes/header.php';
?>
<main class="main-wrap">
    <div class="alert alert--error">
        <?php echo htmlspecialchars('Error deleting crop: ' . mysqli_error($conn)); ?>
    </div>
    <p class="form-actions">
        <a class="btn btn--primary" href="view_crops.php">Back to crops</a>
    </p>
</main>
<?php include 'includes/footer.php'; ?>
