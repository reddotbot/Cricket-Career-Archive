<?php
// Admin login page. Also handles logging out (login.php?logout=1).
require_once 'db.php';

// Log out: clear the session and go back to the home page.
if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header("Location: index.php");
    exit;
}

// Already logged in? No need to see the form.
if (is_admin()) {
    header("Location: index.php");
    exit;
}

$error = '';

// Check the username and password when the form is submitted.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // $username;
    //     header("Location: index.php");
    //     exit;
    }$username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Prepared statement keeps the username from being used for SQL injection.
    $stmt = $conn->prepare("SELECT id, password FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // password_verify() compares the typed password with the stored hash.
    if ($row && password_verify($password, $row['password'])) {
        // New session id after login prevents session fixation.
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['admin_name'] =

    $error = 'Wrong username or password.';
}

require_once 'header.php';
?>

<div class="form-box" style="max-width: 440px;">
    <h1>Admin Login</h1>

    <?php if ($error): ?>
        <div class="flash flash-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <div class="field">
            <label>Username</label>
            <input type="text" name="username" required autofocus>
        </div>

        <div class="field">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Log In</button>
            <a href="index.php" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>

<?php
$conn->close();
require_once 'footer.php';
?>
