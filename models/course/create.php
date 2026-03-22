<?php
include __DIR__ . '/../../config/config.php';


$name = $_POST["name"];

if ($name == "") {
    echo "Naziv kursa mora biti unesen!";
    exit;
}

$sql = "INSERT INTO courses (name) VALUES (?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $name);

if (mysqli_stmt_execute($stmt)) {
    echo "Kurs uspješno dodan!";
} else {
    echo "Greška pri dodavanju kursa!";
}
?>