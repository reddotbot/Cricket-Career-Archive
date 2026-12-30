<?php

// this connects to the database and returns the connection object
// every page does: require once db.php

$host = "localhost";
$user = "cricketer";
$pass= "password";
$dbname = "cricket_db";

// $conn is the connection object that will be used to interact with the database
$conn = new mysqli($host, $user, $pass, $dbname);

if($conn->connect_error){  // holds the error message if connection fails
    die("Connection Failed: " . $conn->connect_error); // die: aborts the program and returns the error message

}

// makes sure that text comes proper utf-8 encoding, so that special characters are displayed correctly
$conn->set_charset("utf8mb4");

// Start the session once, so every page can remember who is logged in.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Returns true when an admin is logged in.
function is_admin() {
    return isset($_SESSION['admin_id']);
}

// Put this at the top of any page only admins may open. Visitors are sent to the login page.
function require_admin() {
    if (!is_admin()) {
        header("Location: login.php");
        exit;
    }
}
?>