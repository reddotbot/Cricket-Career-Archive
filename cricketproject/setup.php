<?php
// Setup script for initializing the cricket database and player table.

// Connect to MySQL using the project database credentials.
$conn = new mysqli("localhost", "cricketer", "password",);

// Stop execution if the database connection fails.
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);

// Create the database if it does not already exist.
$sql = " 
    CREATE DATABASE IF NOT EXISTS cricket_db;
    ";

$conn->query($sql);

// Select the cricket database so table creation and data operations run in the correct database.
$conn->select_db("cricket_db");

// Create the players table with all required player information fields.
$sql = "
    CREATE TABLE IF NOT EXISTS players (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        image VARCHAR(225) DEFAULT '',
        team VARCHAR(100) DEFAULT '',
        country VARCHAR(100) DEFAULT '',
        age INT DEFAULT 0,
        cost VARCHAR(100) DEFAULT '',
        formats VARCHAR(225) DEFAULT '',
        tournaments VARCHAR(225) DEFAULT '',
        role VARCHAR(100) DEFAULT '',
        runs INT DEFAULT 0,
        centuries INT DEFAULT 0,
        wickets INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
";

// Execute the table creation query.
$conn->query($sql);

// If the table already existed from an older setup, add the missing tournaments column.
$check = $conn->query("SHOW COLUMNS FROM players LIKE 'tournaments'");
if ($check && $check->num_rows === 0) {
    $conn->query("ALTER TABLE players ADD COLUMN tournaments VARCHAR(225) DEFAULT '' AFTER formats");
}

// Create the admins table used by the login page.
$conn->query("
    CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL
    )
");

// Add a first admin account if there is none yet (username: admin, password: admin123).
// The password is stored as a hash, never as plain text. Change it after your first login.
$res = $conn->query("SELECT id FROM admins LIMIT 1");
if ($res && $res->num_rows === 0) {
    $adminUser = 'admin';
    $adminHash = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $adminUser, $adminHash);
    $stmt->execute();
    $stmt->close();
}

// Inform the user that setup is complete and link to the main cricket page.
echo "Database and table created. <a href='index.php'>Go to Cricket Page</a>";

// Close the database connection when setup is finished.
$conn->close();

?>