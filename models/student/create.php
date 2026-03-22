<?php
include __DIR__ . '/../../config/config.php';

$name      = $_POST["name"];
$email     = $_POST["email"];
$course_id = $_POST["course_id"];

if ($name == "" || $email == "" || $course_id == "") {
    echo "Sva polja moraju biti popunjena!";
    exit;
}

$sql = "INSERT INTO students (name, email, course_id) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $course_id);

if (mysqli_stmt_execute($stmt)) {
    echo "Student uspješno dodan!";
} else {
    echo "Greška pri dodavanju studenta (email već postoji?)";
}
?>