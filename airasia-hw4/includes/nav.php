<?php $currentPage = $currentPage ?? ''; ?>
<header class="site-header"><a class="brand" href="card-list.php"><span class="brand-mark">airasia</span><span class="brand-label">REWARDS</span></a>
<nav aria-label="Main navigation" class="header-nav">
<?php if (!empty($_SESSION['userId'])): ?>
<a class="header-link" href="card-list.php">Gift Cards</a>
<?php if ($_SESSION['role'] === 'Admin'): ?><a class="header-link" href="card-add.php">Add Gift Card</a><a class="header-link" href="cust-add.php">Add Customer</a><?php else: ?><a class="header-link" href="customer-profile.php">My Profile</a><a class="header-link" href="redeem.php">Redeem</a><?php endif; ?>
<a class="header-link" href="logout.php">Log Out</a>
<?php endif; ?></nav></header>
