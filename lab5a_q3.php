<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><title>Lab 5a Q3 - Calculate Area</title><link rel="stylesheet" href="style.css"></head>
<body><main class="container">
<h1>Area of a Rectangle</h1>
<?php
function calculateArea(float $width, float $length): float {
    return $width * $length;
}
$width = 4;
$length = 2;
$area = calculateArea($width, $length);
?>
<p>The area of a rectangle with a width of <?= $width ?> and <?= $length ?> is <?= $area ?>.</p>
</main></body></html>