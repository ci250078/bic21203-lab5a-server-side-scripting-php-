
<!DOCTYPE html>
<html lang="en">
<head>
       <title>Lab 5a Q2</title>
</head>
<body>

<?php

function calculateArea($width, $height) {
     $area = $width * $height;
return $area;
}

$width = 6;
$height = 5;

$result = calculateArea($width, $height);

echo "The area of a rectangle  with the width of ".$width." and ".$height. " is " .$result;

?>

</body>
</html>