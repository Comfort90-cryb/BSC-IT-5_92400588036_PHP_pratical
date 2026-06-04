<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
    $arr1 = array("10", "20", "30");
    $arr2 = array("40", "50", "60");

    $merged = array_merge($arr1, $arr2);

    echo "Merged Array:<br>";

    for ($i = 0; $i < count($merged); $i++) {
    echo $merged[$i] . "<br>";
}
?>
</body>
</html>