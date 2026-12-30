<?php
// Include the shared database connection.
require_once 'db.php';

// Only a logged-in admin may add players.
require_admin();

// Store a validation message for form errors.
$error = '';

// Handle form submission when the page receives POST data.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect and sanitize user input from the form.
    $name = trim($_POST['name'] ?? '');
    $image = $_POST['image'] ?? '';
    $country = $_POST['country'] ?? '';
    $team = $_POST['team'] ?? '';
    $age = (int)($_POST['age'] ?? 0);
    $cost = $_POST['cost'] ?? '';
    $role = $_POST['role'] ?? '';
    $runs = (int)($_POST['runs'] ?? 0);
    $centuries = (int)($_POST['centuries'] ?? 0);
    $wickets = (int)($_POST['wickets'] ?? 0);

    // Convert selected checkbox values into comma-separated strings for storage.
    $formats = isset($_POST['formats']) ? implode(',', $_POST['formats']) : '';
    $tournaments = isset($_POST['tournaments']) ? implode(',', $_POST['tournaments']) : '';

    // Validate that the player name is provided.
    if ($name === '') {
        $error = 'Name is required.';
    } else {
        // Insert the new player into the database.
        $sql = "INSERT INTO players
        (name, image, team, country, age, cost, formats, tournaments, role, runs, centuries, wickets)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssissssiii",
            $name,
            $image,
            $team,
            $country,
            $age,
            $cost,
            $formats,
            $tournaments,
            $role,
            $runs,
            $centuries,
            $wickets
        );

        $stmt->execute();
        $stmt->close();

        // Redirect back to the dashboard after saving.
        header("Location: dashboard.php?added=1");
        exit;
    }
}

// Include the shared page header.
require_once "header.php";
?>

<div class="form-box">
    <!-- Page title -->
    <h1>Add a New Cricketer</h1>

    <!-- Show validation message if there is an error -->
    <?php if ($error): ?>
        <div class="flash flash-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Main form for adding a player -->
    <form method="POST" action="add.php">

        <!-- Basic personal details -->
        <div class="field">
            <label>Full Name *</label>
            <input type="text" name="name" required>
        </div>

        <div class="field">
            <label>Image URL</label>
            <input type="text" name="image" placeholder="https://...">
        </div>

        <div class="row">
            <div class="field">
                <label>Country</label>
                <input type="text" name="country">
            </div>
            <div class="field">
                <label>Team / Franchise</label>
                <input type="text" name="team">
            </div>
        </div>

        <div class="row">
            <div class="field">
                <label>Age</label>
                <input type="number" name="age" min="0" value="0">
            </div>
            <div class="field">
                <label>Cost</label>
                <input type="text" name="cost" placeholder="₹15 crore">
            </div>
        </div>

        <!-- Checkbox options for formats played -->
        <div class="field check-group">
            <label>Formats Played</label><br>
            <label><input type="checkbox" name="formats[]" value="Test"> Test</label>
            <label><input type="checkbox" name="formats[]" value="ODI"> ODI</label>
            <label><input type="checkbox" name="formats[]" value="T20I"> T20I</label>
        </div>

        <!-- Checkbox options for tournaments -->
        <div class="field check-group">
            <label>Tournaments</label><br>
            <label><input type="checkbox" name="tournaments[]" value="World Cup"> World Cup</label>
            <label><input type="checkbox" name="tournaments[]" value="T20 World Cup"> T20 World Cup</label>
            <label><input type="checkbox" name="tournaments[]" value="Champions Trophy"> Champions Trophy</label>
            <label><input type="checkbox" name="tournaments[]" value="Asia Cup"> Asia Cup</label>
        </div>

        <!-- Role selection -->
        <div class="field">
            <label>Role</label>
            <select name="role">
                <option value="">— Select —</option>
                <option>Batsman</option>
                <option>Bowler</option>
                <option>All-rounder</option>
                <option>Wicketkeeper</option>
            </select>
        </div>

        <!-- Batting and bowling statistics -->
        <div class="row">
            <div class="field">
                <label>Runs</label>
                <input type="number" name="runs" min="0" value="0">
            </div>
            <div class="field">
                <label>Centuries</label>
                <input type="number" name="centuries" min="0" value="0">
            </div>
        </div>

        <div class="field">
            <label>Wickets</label>
            <input type="number" name="wickets" min="0" value="0">
        </div>

        <!-- Form actions -->
        <div class="form-actions">
            <button type="submit" class="btn">Save Player</button>
            <a href="dashboard.php" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>

<?php
// Close the database connection and include the footer.
$conn->close();
require_once 'footer.php';
?>