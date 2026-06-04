<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   
<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $book = $_POST['book'];

    echo "<h2>Submitted Details</h2>";
    echo "Name: " . $name . "<br>";
    echo "Text Book: " . $book . "<br>";
}
?>

<form method="post">
    Name: <input type="text" name="name"><br><br>
    Text Book: <input type="text" name="book"><br><br>
    <input type="submit" name="submit" value="Submit">
</form>
</body>
</html>