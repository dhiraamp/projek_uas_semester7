<?php
$page = $_GET['page'] ?? '';


$profileImage = 'https://www.shutterstock.com/image-vector/fresh-natural-coffee-bean-logo-600nw-2650987887.jpg';

if ($role === 'admin') {
    $profileImage = 'https://w1.pngwing.com/pngs/594/382/png-transparent-tea-leaf-logo-coffee-coffeeleaf-tea-coffee-bean-fair-trade-coffee-fruit-avocado-cup.png';
} elseif ($role === 'kasir') {
    $profileImage = 'https://cdn-icons-png.flaticon.com/512/1995/1995574.png';
} elseif ($role === 'barista') {
    $profileImage = 'https://w1.pngwing.com/pngs/594/382/png-transparent-tea-leaf-logo-coffee-coffeeleaf-tea-coffee-bean-fair-trade-coffee-fruit-avocado-cup.png';
}
?>

<div class="sidebar" id="sidebar">
    <div class="profile">
        <img
            src="<?= $profileImage ?>"
            alt="<?= ucfirst($role) ?>"
            style="width:60px; height:60px; object-fit:cover; border-radius:50%;">
    </div>

    <h5><?= strtoupper($role); ?></h5>

    <div class="menu">

        <!-- ADMIN -->
        <?php if ($role === 'admin'): ?>
            <a href="index.php?page=dashboard"
                class="<?= ($page == 'dashboard') ? 'active' : '' ?>">
                <i class="fa-solid fa-chart-line"></i> Dashboard
            </a>

            <a href="index.php?page=orders"
                class="<?= ($page == 'orders') ? 'active' : '' ?>">
                <i class="fa-solid fa-receipt"></i> Orders
            </a>

            <a href="index.php?page=inventory"
                class="<?= ($page == 'inventory') ? 'active' : '' ?>">
                <i class="fa-solid fa-boxes-stacked"></i> Inventory
            </a>

            <!-- KASIR -->
        <?php elseif ($role === 'kasir'): ?>
            <a href="index.php?page=orders"
                class="<?= ($page == 'orders') ? 'active' : '' ?>">
                <i class="fa-solid fa-receipt"></i> Orders
            </a>

            <!-- BARISTA -->
        <?php elseif ($role === 'barista'): ?>
            <a href="index.php?page=overview"
                class="<?= ($page == 'overview') ? 'active' : '' ?>">
                <i class="fa-solid fa-mug-hot"></i> Overview
            </a>

            <a href="index.php?page=orders"
                class="<?= ($page == 'orders') ? 'active' : '' ?>">
                <i class="fa-solid fa-receipt"></i> Orders
            </a>

            <a href="index.php?page=inventory"
                class="<?= ($page == 'inventory') ? 'active' : '' ?>">
                <i class="fa-solid fa-boxes-stacked"></i> Inventory
            </a>
        <?php endif; ?>

        <hr>

        <a href="logout.php">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>

    </div>
</div>