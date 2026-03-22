<?php
include __DIR__ . '/../../config/config.php';

$result = mysqli_query($conn, "SELECT id, name FROM courses");

$courses = [];

while ($row = mysqli_fetch_assoc($result)) {
    $courses[] = $row;
}

echo json_encode($courses);
?>