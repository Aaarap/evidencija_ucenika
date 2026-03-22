<?php
include __DIR__ . '/../../config/config.php';


$id   = $_POST["id"];
$name = $_POST["name"];

if ($id == "" || $name == "") {
    echo "Sva polja su obavezna!";
    exit;
}

$sql = "UPDATE courses SET name=? WHERE id=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "si", $name, $id);

if (mysqli_stmt_execute($stmt)) {
    echo "Kurs je izmijenjen!";
} else {
    echo "Greška pri izmjeni kursa!";
}
?>