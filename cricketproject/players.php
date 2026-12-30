<?php
// Include the shared database connection setup.
require_once 'db.php';

// Fetch all player records from the database.
$result = $conn->query("SELECT * FROM players");

// Stop the page if the query fails.
if (!$result) {
    die("Error: " . $conn->error);
}

// Show a message when no player records exist yet.
if ($result->num_rows ===0) {
    echo '<p class="empty"> No players yet.' . (is_admin() ? ' <a href="add.php">Add one</a>' : '') . '</p>';
} 
else {
    // Start the grid container for all player cards.
    echo '<div class="grid">';
    
    // Loop through each player and render a card with their info.
    while ($player = $result->fetch_assoc()){
        // Use a default image if the player has no image uploaded.
        // urlencode() encodes special characters in the player name so the image URL stays valid.
        $img = $player['image'] ?: 'https://via.placeholder.com/400x300?text=' . urlencode($player['name']);

        // array_filter() removes empty values from the exploded formats list before displaying tags.
        $formats = array_filter(explode(',', $player['formats']));
        $tournaments = array_filter(explode(',', $player['tournaments'] ?? ''));
        ?>
        <div class="card">
            <!-- Poster area: image, cost badge, role chip and name overlay -->
            <div class="card-media">
                <!-- htmlspecialchars() prevents HTML/JS injection by converting special characters to safe entities. -->
                <img src="<?php echo htmlspecialchars($img); ?>" alt="">

                <span class="card-badge"><?php echo htmlspecialchars($player['cost']); ?></span>
                <span class="card-role"><?php echo htmlspecialchars($player['role']); ?></span>

                <div class="card-overlay">
                    <!-- htmlspecialchars() escapes user data before printing it to the page. -->
                    <h2><?php echo htmlspecialchars($player['name']); ?></h2>
                    <div class="card-sub"><?php echo htmlspecialchars($player['country']); ?></div>
                </div>
            </div>

            <div class="card-body">
                <!-- Basic profile information -->
                <p><b>Country:</b> <?php echo htmlspecialchars($player['country']); ?></p>
                <p><b>Team:</b> <?php echo htmlspecialchars($player['team']); ?></p>
                <!-- &nbsp; adds a non-breaking space so the text stays neatly spaced in the layout. -->
                <p><b>Age:</b> <?php echo $player['age']; ?> &nbsp;|&nbsp; <b>Role:</b> <?php echo htmlspecialchars($player['role']); ?></p>
                <p><b>Cost:</b> <?php echo htmlspecialchars($player['cost']); ?></p>

                <!-- Display player formats as tags -->
                <div>
                    <?php foreach ($formats as $f) echo '<span class="tag">' . htmlspecialchars($f) . '</span>'; ?>
                </div>

                <!-- Display tournaments as gold tags -->
                <div>
                    <?php foreach ($tournaments as $t) echo '<span class="tag tag-gold">' . htmlspecialchars($t) . '</span>'; ?>
                </div>

                <!-- Statistics section -->
                <div class="stats">
                    <span> Runs: <?php echo $player['runs']; ?></span>
                    <span> Centuries: <?php echo $player['centuries']; ?></span>
                    <span> Wickets: <?php echo $player['wickets']; ?></span>
                    <span> ID: #<?php echo $player['id']; ?></span>
                </div>
            
                <!-- Button that opens the full details page for this player -->
                <div class="card-actions">
                    <a class="btn" href="player.php?id=<?php echo $player['id']; ?>">View Details</a>
                </div>
            </div>
        </div>
    <?php
    }

    // Close the grid container after all cards are rendered.
    echo '</div>';
}
?>