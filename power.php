<?php
/*
 * Student ID:   2340115
 * Student Name: Ibrahim Alssaggaff
 * CPIT-405 Lab 10 - Task 1: Power function
 */

// Recursive version: base^exponent = base * base^(exponent - 1)
function powerRecursive($base, $exponent)
{
    if ($exponent == 0) {
        return 1;
    }
    if ($exponent < 0) {
        return 1 / powerRecursive($base, -$exponent);
    }
    return $base * powerRecursive($base, $exponent - 1);
}

// Iterative version: multiply base by itself "exponent" times
function powerIterative($base, $exponent)
{
    $result = 1;
    for ($i = 0; $i < abs($exponent); $i++) {
        $result *= $base;
    }
    return $exponent < 0 ? 1 / $result : $result;
}

$base = isset($_GET['base']) ? (float) $_GET['base'] : 2;
$exponent = isset($_GET['exp']) ? (int) $_GET['exp'] : 10;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task 1 - Power Function</title>
</head>
<body>
    <h1>Task 1: Power Function</h1>

    <form method="get">
        <label>Base: <input type="number" step="any" name="base" value="<?= htmlspecialchars($base) ?>"></label>
        <label>Exponent: <input type="number" name="exp" value="<?= htmlspecialchars($exponent) ?>"></label>
        <button type="submit">Calculate</button>
    </form>

    <p>Recursive: <?= $base ?><sup><?= $exponent ?></sup> = <strong><?= powerRecursive($base, $exponent) ?></strong></p>
    <p>Iterative: <?= $base ?><sup><?= $exponent ?></sup> = <strong><?= powerIterative($base, $exponent) ?></strong></p>

    <p><a href="index.php">Back</a></p>
</body>
</html>
