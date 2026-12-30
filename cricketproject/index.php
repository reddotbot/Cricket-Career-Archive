<?php require_once 'header.php'; ?>

<!-- Page heading. Admins also get a shortcut to the dashboard. -->
<div class="page-head">
    <div>
        <h1 class="page-title">All Cricketers</h1>
        <p class="page-sub">Browse every player in the database.</p>
    </div>
    <?php if (is_admin()): ?>
        <a class="btn" href="dashboard.php">Go to Dashboard</a>
    <?php endif; ?>
</div>

<?php require_once 'players.php';?>

<?php require_once 'footer.php';?>