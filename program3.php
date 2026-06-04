<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <?php
    $a = 10;
    $b = 5;

    echo "<h1> Arithmetic Operators </h1>";
    echo "Addition: " . ($a + $b) . "<br>";
    echo "Subtraction: " . ($a - $b) . "<br>";
    echo "Multiplication: " . ($a * $b) . "<br>";
    echo "Division: " . ($a / $b) . "<br>";
    echo "Modulus: " . ($a % $b) . "<br><br>";

    echo "<h1>Comparison Operators</h1>";
    echo "Equal: " . ($a == $b) . "<br>";
    echo "Not Equal: " . ($a != $b) . "<br>";
    echo "Greater: " . ($a > $b) . "<br><br>";

    echo "<h1>Logical Operators</h1>";
    $x = true;
    $y = false;

    echo "AND: " . ($x && $y) . "<br>";
    echo "OR: " . ($x || $y) . "<br>";
?>
</body>
</html>