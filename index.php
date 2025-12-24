<?php
// File to store visitor count
$filename = "count.txt";

// If file does not exist, create it with 0
if (!file_exists($filename)) {
    file_put_contents($filename, 0);
}

// Read current count
$count = file_get_contents($filename);

// Increase count by 1
$count++;

// Save updated count
file_put_contents($filename, $count);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Visitor Counter</title>
</head>
<body>

    <h1>Welcome to Our Website!</h1>
    <p>We are glad to have you here.</p>

    <h3>Visitor Count:</h3>
    <p>Total number of visitors: <?php echo $count; ?></p>

</body>
</html>