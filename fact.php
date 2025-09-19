<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
$fact = 1;
$n = 5;
for ($i = 1; $i <= $n; $i++) {
    $fact = $fact * $i;
    echo $fact . " ";
}
?>

</body>
</html>