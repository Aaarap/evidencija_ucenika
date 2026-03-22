<?php
include __DIR__ . '/../../config/config.php';

$id        = $_POST["id"];
$name      = $_POST["name"];
$email     = $_POST["email"];
$course_id = $_POST["course_id"];

if ($id == "" || $name == "" || $email == "" || $course_id == "") {
    echo "Sva polja su obavezna!";
    exit;
}

$sql = "UPDATE students SET name=?, email=?, course_id=? WHERE id=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ssii", $name, $email, $course_id, $id);

if (mysqli_stmt_execute($stmt)) {
    echo "Student je izmijenjen!";
} else {
    echo "Greška pri izmjeni studenta!";
}
?>