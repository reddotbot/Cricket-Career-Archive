<?php
// Public details page for one player: player.php?id=1
require_once 'db.php';

// Read the id from the address bar and make sure it is a number.
$id = (int) ($_GET['id'] ?? 0);

// Look up that one player with a prepared statement.
$stmt = $conn->prepare("SELECT * FROM players WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$player = $stmt->get_result()->fetch_assoc();
$stmt->close();

require_once 'header.php';
?>

<a class="back-link" href="index.php">&larr; Back to all players</a>

<?php if (!$player): ?>
    <div class="flash flash-error">Player not found.</div>

<?php else: ?>
    <?php
        // Turn the comma-separated values from the database into lists.
        $formats     = array_filter(explode(',', $player['formats']));
        $tournaments = array_filter(explode(',', $player['tournaments'] ?? ''));
    ?>

    <div class="detail">
        <!-- Photo, or the first letter of the name when there is no photo -->
        <div class="detail-photo">
            <?php if ($player['image']): ?>
                <img src="<?php echo htmlspecialchars($player['image']); ?>" alt="<?php echo htmlspecialchars($player['name']); ?>">
            <?php else: ?>
                <div class="detail-noimg"><?php echo htmlspecialchars(function_exists('mb_substr') ? mb_substr($player['name'], 0, 1) : substr($player['name'], 0, 1)); ?></div>
            <?php endif; ?>
        </div>

        <div class="detail-info">
            <?php if ($player['role']): ?>
                <span class="tag"><?php echo htmlspecialchars($player['role']); ?></span>
            <?php endif; ?>

            <h1 class="detail-name"><?php echo htmlspecialchars($player['name']); ?></h1>
            <p class="detail-sub"><?php echo htmlspecialchars($player['country']); ?><?php echo $player['team'] ? ' · ' . htmlspecialchars($player['team']) : ''; ?></p>

            <!-- Basic facts -->
            <div class="detail-facts">
                <div class="fact"><span>Age</span><b><?php echo $player['age']; ?></b></div>
                <div class="fact"><span>Cost</span><b><?php echo htmlspecialchars($player['cost']) ?: '—'; ?></b></div>
                <div class="fact"><span>Country</span><b><?php echo htmlspecialchars($player['country']) ?: '—'; ?></b></div>
                <div class="fact"><span>Team</span><b><?php echo htmlspecialchars($player['team']) ?: '—'; ?></b></div>
            </div>

            <h3>Formats played</h3>
            <div>
                <?php foreach ($formats as $f) echo '<span class="tag">' . htmlspecialchars($f) . '</span>'; ?>
                <?php if (!$formats) echo '<span class="page-sub">None listed</span>'; ?>
            </div>

            <h3>Tournaments</h3>
            <div>
                <?php foreach ($tournaments as $t) echo '<span class="tag tag-gold">' . htmlspecialchars($t) . '</span>'; ?>
                <?php if (!$tournaments) echo '<span class="page-sub">None listed</span>'; ?>
            </div>

            <!-- Career numbers -->
            <div class="detail-stats">
                <div class="detail-stat"><b><?php echo number_format($player['runs']); ?></b><span>Runs</span></div>
                <div class="detail-stat"><b><?php echo number_format($player['centuries']); ?></b><span>Centuries</span></div>
                <div class="detail-stat"><b><?php echo number_format($player['wickets']); ?></b><span>Wickets</span></div>
            </div>

            <!-- Only admins see the edit shortcut -->
            <?php if (is_admin()): ?>
                <p style="margin-top: 22px;">
                    <a class="btn" href="select.php?id=<?php echo $player['id']; ?>">Edit this player</a>
                </p>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<?php
$conn->close();
require_once 'footer.php';
?>
