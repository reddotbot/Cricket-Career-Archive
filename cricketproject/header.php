<?php

require_once 'db.php';
// Get the current page name so the active navigation link can be highlighted.
$current = basename($_SERVER['PHP_SELF']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta tags for character encoding and responsive layout -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Page title and stylesheet connection -->
    <title>Cricketers Info</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/jpg" href="assets/logo.jpg">
    <!-- The ?v= number changes whenever style.css is edited, so the browser never uses an old cached copy -->
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime(__DIR__ . '/style.css'); ?>">
</head>
<body>
    <!-- Main site header and navigation bar -->
    <header>
        <div class="nav-wrap">
            <!-- Brand/logo link to the homepage -->
            <a class="brand" href="index.php">Cricketers Info</a>

            <!-- Navigation links with an active state based on the current page -->
         <nav>
    <a href="index.php" class="<?php echo ($current == 'index.php' || $current == 'player.php') ? 'active' : ''; ?>">Home</a>
    <a href="about.php" class="<?php echo ($current == 'about.php') ? 'active' : ''; ?>">About</a>
    <?php if (is_admin()): ?>
        <a href="dashboard.php" class="<?php echo in_array($current, ['dashboard.php', 'add.php', 'select.php']) ? 'active' : ''; ?>">Dashboard</a>
        <a href="login.php?logout=1" class="nav-add">Logout</a>
    <?php else: ?>
        <a href="login.php" class="nav-add <?php echo ($current == 'login.php') ? 'active' : ''; ?>">Admin Login</a>
    <?php endif; ?>
</nav>
        </div>
    </header>

    <!-- Main content area for page-specific content -->
    <main class="container">