<?php
// Load the database connection for this page.
require_once 'db.php';

// Only a logged-in admin may edit or delete players.
require_admin();

// Delete a player when the delete form is submitted.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int) $_POST['id'];

    $sql  = "DELETE FROM players WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php?deleted=1");
    exit;
}

// Update a player record when the edit form is submitted.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
    $id        = (int) $_POST['id'];
    $name      = trim($_POST['name'] ?? '');
    $image     = $_POST['image'] ?? '';
    $country   = $_POST['country'] ?? '';
    $team      = $_POST['team'] ?? '';
    $age       = (int) ($_POST['age'] ?? 0);
    $cost      = $_POST['cost'] ?? '';
    $role      = $_POST['role'] ?? '';
    $runs      = (int) ($_POST['runs'] ?? 0);
    $centuries = (int) ($_POST['centuries'] ?? 0);
    $wickets   = (int) ($_POST['wickets'] ?? 0);

    $formats     = isset($_POST['formats']) ? implode(',', $_POST['formats']) : '';
    $tournaments = isset($_POST['tournaments']) ? implode(',', $_POST['tournaments']) : '';

    $sql = "UPDATE players SET
                name=?, image=?, team=?, country=?, age=?, cost=?,
                formats=?, tournaments=?, role=?, runs=?, centuries=?, wickets=?
            WHERE id=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssissssiiii",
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
        $wickets,
        $id
    );
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php?saved=1");
    exit;
}

// Load the full list of players for the dropdown selector.
$all = $conn->query("SELECT id, name, country FROM players ORDER BY name ASC");

// If a player ID is selected in the URL, load that player's full details.
$player = null;
if (isset($_GET['id']) && $_GET['id'] !== '') {
    $id   = (int) $_GET['id'];
    $sql  = "SELECT * FROM players WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $player = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

require_once 'header.php';
?>

<div class="form-box">
    <!-- Page heading -->
    <h1>Edit / Delete a Player</h1>

    <!-- Success confirmation after saving changes -->
    <?php if (isset($_GET['saved'])): ?>
        <div class="flash">✅ Changes saved.</div>
    <?php endif; ?>

    <!-- Player selection form -->
    <form method="GET" action="select.php" style="margin-bottom: 20px;">
        <div class="field">
            <label>Select a player</label>
            <select name="id" onchange="this.form.submit()">
                <option value="">— Choose a player —</option>
                <?php while ($row = $all->fetch_assoc()): ?>
                    <option value="<?php echo $row['id']; ?>"
                        <?php if ($player && $player['id'] == $row['id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($row['name']) . ' — ' . htmlspecialchars($row['country']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
    </form>

    <?php if (!$player): ?>
        <!-- Empty state when no player has been selected -->
        <p class="empty">Pick a player above to load their details.</p>

    <?php else: ?>
        <!-- Edit form for the selected player -->
        <form method="POST" action="select.php">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?php echo $player['id']; ?>">

            <div class="field">
                <label>Full Name *</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($player['name']); ?>" required>
            </div>

            <div class="field">
                <label>Image URL</label>
                <input type="text" name="image" value="<?php echo htmlspecialchars($player['image']); ?>">
            </div>

            <div class="row">
                <div class="field">
                    <label>Country</label>
                    <input type="text" name="country" value="<?php echo htmlspecialchars($player['country']); ?>">
                </div>
                <div class="field">
                    <label>Team</label>
                    <input type="text" name="team" value="<?php echo htmlspecialchars($player['team']); ?>">
                </div>
            </div>

            <div class="row">
                <div class="field">
                    <label>Age</label>
                    <input type="number" name="age" value="<?php echo $player['age']; ?>">
                </div>
                <div class="field">
                    <label>Cost</label>
                    <input type="text" name="cost" value="<?php echo htmlspecialchars($player['cost']); ?>">
                </div>
            </div>

            <?php
                $active_formats = explode(',', $player['formats']);
                $active_tours   = explode(',', $player['tournaments']);
            ?>

            <div class="field check-group">
                <label>Formats Played</label><br>
                <?php foreach (['Test', 'ODI', 'T20I'] as $f): ?>
                    <label>
                        <input type="checkbox" name="formats[]" value="<?php echo $f; ?>"
                            <?php if (in_array($f, $active_formats)) echo 'checked'; ?>>
                        <?php echo $f; ?>
                    </label>
                <?php endforeach; ?>
            </div>

            <div class="field check-group">
                <label>Tournaments</label><br>
                <?php foreach (['World Cup', 'T20 World Cup', 'Champions Trophy', 'Asia Cup'] as $t): ?>
                    <label>
                        <input type="checkbox" name="tournaments[]" value="<?php echo $t; ?>"
                            <?php if (in_array($t, $active_tours)) echo 'checked'; ?>>
                        <?php echo $t; ?>
                    </label>
                <?php endforeach; ?>
            </div>

            <div class="field">
                <label>Role</label>
                <select name="role">
                    <?php foreach (['', 'Batsman', 'Bowler', 'All-rounder', 'Wicketkeeper'] as $r): ?>
                        <option value="<?php echo $r; ?>"
                            <?php if ($player['role'] == $r) echo 'selected'; ?>>
                            <?php echo $r ?: '— Select —'; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row">
                <div class="field">
                    <label>Runs</label>
                    <input type="number" name="runs" value="<?php echo $player['runs']; ?>">
                </div>
                <div class="field">
                    <label>Centuries</label>
                    <input type="number" name="centuries" value="<?php echo $player['centuries']; ?>">
                </div>
            </div>

            <div class="field">
                <label>Wickets</label>
                <input type="number" name="wickets" value="<?php echo $player['wickets']; ?>">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Save Changes</button>
                <a href="dashboard.php" class="btn btn-ghost">Cancel</a>
            </div>
        </form>

        <!-- Delete form for removing the selected player -->
        <form method="POST" action="select.php"
              onsubmit="return confirm('Delete this player permanently?');"
              style="margin-top: 14px;">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?php echo $player['id']; ?>">
            <button type="submit" class="btn btn-danger">Delete Player</button>
        </form>

    <?php endif; ?>
</div>

<?php
// Close the connection and include the site footer.
$conn->close();
require_once 'footer.php';
?>