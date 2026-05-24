<?php
$pageTitle = 'Home';
include 'includes/header.php';
?>
<main class="main-wrap">
    <section class="hero">
        <h1>Welcome to FarmConnect</h1>
        <p>Register as a farmer or buyer, list your harvest, and browse fresh crops in one place.</p>
    </section>

    <div class="grid-actions">
        <a class="action-card" href="farmer_register.php">
            <span class="action-card__icon" aria-hidden="true">👨‍🌾</span>
            <h2>Farmer register</h2>
            <p>Create your farmer profile so you can sell produce on the marketplace.</p>
            <span class="btn btn--primary">Open registration</span>
        </a>
        <a class="action-card" href="view_farmers.php">
            <span class="action-card__icon" aria-hidden="true">📑</span>
            <h2>Farmers list</h2>
            <p>See all registered farmers with ID, name, phone, and location.</p>
            <span class="btn btn--secondary">View farmers</span>
        </a>
        <a class="action-card" href="buyer_register.php">
            <span class="action-card__icon" aria-hidden="true">🛒</span>
            <h2>Buyer register</h2>
            <p>Sign up as a buyer to discover crops and connect with local farmers.</p>
            <span class="btn btn--primary">Open registration</span>
        </a>
        <a class="action-card" href="view_buyers.php">
            <span class="action-card__icon" aria-hidden="true">👥</span>
            <h2>Buyers list</h2>
            <p>See all registered buyers with ID, name, phone, and location.</p>
            <span class="btn btn--secondary">View buyers</span>
        </a>
        <a class="action-card" href="add_crop.php">
            <span class="action-card__icon" aria-hidden="true">🌾</span>
            <h2>Add crop</h2>
            <p>List quantity, price, and location for crops you have available.</p>
            <span class="btn btn--primary">Add a crop</span>
        </a>
        <a class="action-card" href="view_crops.php">
            <span class="action-card__icon" aria-hidden="true">📋</span>
            <h2>View crops</h2>
            <p>Browse all listings and manage inventory with quick actions.</p>
            <span class="btn btn--secondary">Browse marketplace</span>
        </a>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
