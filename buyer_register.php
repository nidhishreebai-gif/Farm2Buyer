<?php
$pageTitle = 'Buyer registration';
include 'db.php';

$message = '';
$messageType = '';

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $location = $_POST['location'];
    $password = $_POST['password'];

    $sql = "INSERT INTO buyer(name, phone, location, password)
            VALUES('$name', '$phone', '$location', '$password')";

    if (mysqli_query($conn, $sql)) {
        $message = 'Buyer registered successfully.';
        $messageType = 'success';
    } else {
        $message = 'Error: ' . mysqli_error($conn);
        $messageType = 'error';
    }
}

include 'includes/header.php';
?>
<main class="main-wrap">
    <h1 class="page-title">Buyer registration</h1>
    <p class="page-lead">Join as a buyer to explore crops and contact farmers.</p>

    <?php if ($message !== ''): ?>
        <div class="alert alert--<?php echo htmlspecialchars($messageType); ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" novalidate>
            <div class="field">
                <label for="name">Full name</label>
                <input type="text" id="name" name="name" required autocomplete="name" placeholder="e.g. Arjun Mehta">
            </div>
            <div class="field">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone" required autocomplete="tel" placeholder="10-digit mobile">
            </div>
            <div class="field">
                <label for="location">Location</label>
                <input type="text" id="location" name="location" required autocomplete="address-level2" placeholder="City or area">
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="new-password" placeholder="Choose a secure password">
            </div>
            <div class="form-actions">
                <button type="submit" name="submit" class="btn btn--primary">Register as buyer</button>
                <a class="btn btn--secondary" href="view_buyers.php">View buyers list</a>
                <a class="btn btn--ghost" href="index.php">Back to home</a>
            </div>
        </form>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
