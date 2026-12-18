<!DOCTYPE html><html lang="en"><head><title>Lab 5a Q1</title></head><body>
<?php
$name = 'Khong Jia Yi';
$matric = 'AI240176';
$course = 'Bachelor of Computer Science (Multimedia Computing)';
$year = 'Year 3';
$address = '23, Jalan 2, Taman Kelisa Jaya';
?>
<table border="1">
<tr><td>Name</td><td><?= htmlspecialchars($name) ?></td></tr>
<tr><td>Matric number</td><td><?= htmlspecialchars($matric) ?></td></tr>
<tr><td>Course</td><td><?= htmlspecialchars($course) ?></td></tr>
<tr><td>Year of study</td><td><?= htmlspecialchars($year) ?></td></tr>
<tr><td>Address</td><td><?= htmlspecialchars($address) ?></td></tr>
</table></body></html>
