<?php
/*
 * Student ID:   2340115
 * Student Name: Ibrahim Alssaggaff
 * CPIT-405 Lab 10 - Task 3: Connect to MariaDB and list all databases
 */

// Change these to match your MariaDB setup (XAMPP default: root with no password)
$host = "localhost";
$user = "root";
$password = "";

mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli($host, $user, $password);

if ($conn->connect_error) {
    die("Connection failed: " . htmlspecialchars($conn->connect_error));
}

$result = $conn->query("SHOW DATABASES");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task 3 - Databases</title>
</head>
<body>
    <h1>Task 3: All Databases</h1>
    <p>Connected successfully to <strong><?= htmlspecialchars($host) ?></strong>.</p>

    <?php if ($result): ?>
        <ol>
            <?php while ($row = $result->fetch_row()): ?>
                <li><?= htmlspecialchars($row[0]) ?></li>
            <?php endwhile; ?>
        </ol>
        <p>Total: <?= $result->num_rows ?> databases</p>
        <?php $result->free(); ?>
    <?php else: ?>
        <p>Query failed: <?= htmlspecialchars($conn->error) ?></p>
    <?php endif; ?>

    <?php $conn->close(); ?>
    <p><a href="index.php">Back</a></p>
</body>
</html>
