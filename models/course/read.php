<?php
include __DIR__ . '/../../config/config.php';

$limit = 5;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$result = mysqli_query($conn, "SELECT * FROM courses LIMIT $limit OFFSET $offset");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>{$row['id']}</td>";
    echo "<td>{$row['name']}</td>";
    echo "<td>
        <button class='btn btn-warning btn-sm'
            onclick=\"editCourse('{$row['id']}', '{$row['name']}')\">Edit</button>
        <button class='btn btn-danger btn-sm'
            onclick=\"deleteCourse({$row['id']})\">Delete</button>
    </td>";
    echo "</tr>";
}
?>