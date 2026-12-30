<?php
$name = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
}
?>

<form method="POST" action="">
    <label>Name:</label>
    <input type="text" name="name" >
    <button type="submit">Send</button>
</form>

    <p>nothing burger: <?php echo ($name); ?></p>
