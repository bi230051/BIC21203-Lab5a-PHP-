
<!DOCTYPE html>
<html>
<head>
    <title>Lab 5a Q3</title>
</head>
<body>

<?php
function calculateArea($length, $width) {
    $area = $length * $width;
    return $area;
}

$length = 10;
$width = 5;

$result = calculateArea($length, $width);

echo "Length: " . $length . "<br>";
echo "Width: " . $width . "<br>";
echo "Area of Rectangle: " . $result;
?>

</body>
</html>
