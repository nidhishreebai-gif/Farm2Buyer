<?php
$pageTitle = 'Add crop';
include 'db.php';

$message = '';
$messageType = '';

if (isset($_POST['submit'])) {
    $farmer_id = $_POST['farmer_id'];
    $crop_name = $_POST['crop_name'];
    $quantity = $_POST['quantity'];
    $price_per_kg = $_POST['price_per_kg'];
    $location = $_POST['location'];
    $status = $_POST['status'];

    $sql = "INSERT INTO crop(farmer_id, crop_name, quantity, price_per_kg, location, status)
            VALUES('$farmer_id', '$crop_name', '$quantity', '$price_per_kg', '$location', '$status')";

    if (mysqli_query($conn, $sql)) {
        $message = 'Crop added successfully.';
        $messageType = 'success';
    } else {
        $message = 'Error: ' . mysqli_error($conn);
        $messageType = 'error';
    }
}

include 'includes/header.php';
?>
<main class="main-wrap">
    <h1 class="page-title">Add crop</h1>
    <p class="page-lead">List a new harvest with pricing and availability for buyers to see.</p>

    <?php if ($message !== ''): ?>
        <div class="alert alert--<?php echo htmlspecialchars($messageType); ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" novalidate>
            <div class="field">
                <label for="farmer_id">Farmer ID</label>
                <input type="number" id="farmer_id" name="farmer_id" required min="1" placeholder="Your farmer record ID">
                <p class="field-hint">Use the ID from your farmer registration in the database.</p>
            </div>
            <div class="field">
                <label for="crop_name">Crop name</label>
                <input type="text" id="crop_name" name="crop_name" required placeholder="e.g. Organic tomatoes">
            </div>
            <div class="field">
                <label for="quantity">Quantity (kg)</label>
                <input type="number" id="quantity" name="quantity" required min="0" step="0.01" placeholder="0">
            </div>
            <div class="field">
                <label for="price_per_kg">Price per kg</label>
                <input type="number" id="price_per_kg" name="price_per_kg" required min="0" step="0.01" placeholder="0">
            </div>
            <div class="field">
                <label for="location">Pickup / farm location</label>
                <input type="text" id="location" name="location" required placeholder="Village, mandi, or landmark">
            </div>
            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="Available" selected>Available</option>
                    <option value="Sold out">Sold out</option>
                    <option value="Reserved">Reserved</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" name="submit" class="btn btn--primary">Add crop</button>
                <a class="btn btn--secondary" href="view_crops.php">View all crops</a>
                <a class="btn btn--ghost" href="index.php">Home</a>
            </div>
        </form>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
