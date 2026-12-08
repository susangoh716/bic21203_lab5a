<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Lab 5a Q1 - Personal Details</title><link rel="stylesheet" href="style.css"></head>
<body><main class="container">
<h1>Personal Details</h1>
<?php
$name = "Goh Shu Shan";
$matricNumber = "AI240150";
$course = "BIC21203 Web Development";
$yearOfStudy = "Please enter your current year of study";
$address = "Please enter your address";
?>
<table>
<tr><th>Details</th><th>Information</th></tr>
<tr><td>Name</td><td><?= htmlspecialchars($name) ?></td></tr>
<tr><td>Matric Number</td><td><?= htmlspecialchars($matricNumber) ?></td></tr>
<tr><td>Course</td><td><?= htmlspecialchars($course) ?></td></tr>
<tr><td>Year of Study</td><td><?= htmlspecialchars($yearOfStudy) ?></td></tr>
<tr><td>Address</td><td><?= htmlspecialchars($address) ?></td></tr>
</table>
<p>Replace the year of study and address with your actual details before taking the screenshot.</p>
</main></body></html>