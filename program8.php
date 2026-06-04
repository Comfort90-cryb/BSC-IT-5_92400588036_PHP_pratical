<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
    
    $arr = array("10", "20", "30");
    
    echo "Array Values are:<br>";
    
    for ($i = 0; $i < count($arr); $i++) {
        echo $arr[$i] . "<br>";
    }
    
?>
</body>
</html>