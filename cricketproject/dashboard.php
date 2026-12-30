<?php
// Admin dashboard: add, edit and delete players from one place.
require_once 'db.php';

// Visitors who are not logged in are sent to the login page.
require_admin();

// Delete a player when a delete button on the table is pressed.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int) ($_POST['id'] ?? 0);

    $stmt = $conn->prepare("DELETE FROM players WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php?deleted=1");
    exit;
}

// Totals for the summary tiles at the top.
$totals = $conn->query("
    SELECT COUNT(*) AS players,
           COALESCE(SUM(runs), 0) AS runs,
           COALESCE(SUM(centuries), 0) AS centuries,
           COALESCE(SUM(wickets), 0) AS wickets
    FROM players
")->fetch_assoc();

// All players, newest first, for the management table.
$result = $conn->query("SELECT * FROM players ORDER BY id DESC");

require_once 'header.php';
?>

<!-- Heading with the add button -->
<div class="page-head">
    <div>
        <h1 class="page-title">Admin Dashboard</h1>
        <p class="page-sub">Welcome, <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'admin'); ?>. Add, edit or delete players here.</p>
    </div>
    <a class="btn" href="add.php">+ Add New Player</a>
</div>

<!-- Messages after an action -->
<?php if (isset($_GET['added'])): ?>
    <div class="flash">Player added successfully.</div>
<?php endif; ?>
<?php if (isset($_GET['saved'])): ?>
    <div class="flash">Changes saved.</div>
<?php endif; ?>
<?php if (isset($_GET['deleted'])): ?>
    <div class="flash">Player deleted.</div>
<?php endif; ?>

<!-- Summary tiles -->
<div class="summary">
    <div class="summary-tile">
        <div class="summary-num"><?php echo (int) $totals['players']; ?></div>
        <div class="summary-label">Players</div>
    </div>
    <div class="summary-tile">
        <div class="summary-num"><?php echo number_format((int) $totals['runs']); ?></div>
        <div class="summary-label">Total runs</div>
    </div>
    <div class="summary-tile">
        <div class="summary-num"><?php echo number_format((int) $totals['centuries']); ?></div>
        <div class="summary-label">Total centuries</div>
    </div>
    <div class="summary-tile">
        <div class="summary-num"><?php echo number_format((int) $totals['wickets']); ?></div>
        <div class="summary-label">Total wickets</div>
    </div>
</div>

<!-- Players table -->
<?php if (!$result || $result->num_rows === 0): ?>
    <p class="empty">No players yet. <a href="add.php">Add the first one</a></p>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Country</th>
                    <th>Role</th>
                    <th>Runs</th>
                    <th>Centuries</th>
                    <th>Wickets</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($p = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php if ($p['image']): ?>
                                <img class="thumb" src="<?php echo htmlspecialchars($p['image']); ?>" alt="">
                            <?php else: ?>
                                <div class="thumb"></div>
                            <?php endif; ?>
                        </td>
                        <td><b><?php echo htmlspecialchars($p['name']); ?></b></td>
                        <td><?php echo htmlspecialchars($p['country']); ?></td>
                        <td><?php echo htmlspecialchars($p['role']); ?></td>
                        <td><?php echo $p['runs']; ?></td>
                        <td><?php echo $p['centuries']; ?></td>
                        <td><?php echo $p['wickets']; ?></td>
                        <td>
                            <div class="row-actions">
                                <a class="btn btn-sm btn-ghost" href="player.php?id=<?php echo $p['id']; ?>">View</a>
                                <a class="btn btn-sm" href="select.php?id=<?php echo $p['id']; ?>">Edit</a>
                                <form method="POST" action="dashboard.php"
                                      onsubmit="return confirm('Delete this player permanently?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php
$conn->close();
require_once 'footer.php';
?>
