<?php
include __DIR__ . '/../../config/config.php';

$limit = 5;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$result = mysqli_query($conn, "
    SELECT s.id, s.name, s.email, c.name AS course_name
    FROM students s
    LEFT JOIN courses c ON s.course_id = c.id
    LIMIT $limit OFFSET $offset
");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>{$row['id']}</td>";
    echo "<td>{$row['name']}</td>";
    echo "<td>{$row['email']}</td>";
    echo "<td>{$row['course_name']}</td>";
    echo "<td>
        <button class='btn btn-warning btn-sm'
            onclick=\"editStudent('{$row['id']}', '{$row['name']}', '{$row['email']}', '{$row['course_name']}')\">Edit</button>
        <button class='btn btn-danger btn-sm'
            onclick=\"deleteStudent({$row['id']})\">Delete</button>
    </td>";
    echo "</tr>";
}
?>