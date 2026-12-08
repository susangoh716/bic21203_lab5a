<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><title>Lab 5a Q2 - Students</title><link rel="stylesheet" href="style.css"></head>
<body><main class="container">
<h1>Student Information</h1>
<?php
$students = [
    ['name' => 'Alice', 'program' => 'BIP', 'age' => 21],
    ['name' => 'Bob', 'program' => 'BIS', 'age' => 20],
    ['name' => 'Raju', 'program' => 'BIT', 'age' => 22]
];
?>
<table>
<tr><th>Name</th><th>Program</th><th>Age</th></tr>
<?php foreach ($students as $student): ?>
<tr>
<td><?= htmlspecialchars($student['name']) ?></td>
<td><?= htmlspecialchars($student['program']) ?></td>
<td><?= htmlspecialchars((string)$student['age']) ?></td>
</tr>
<?php endforeach; ?>
</table>
</main></body></html>