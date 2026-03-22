<?php
include __DIR__ . '/../../config/config.php';

$id = $_POST["id"];

if ($id == "") {
    echo "ID kursa mora biti unesen!";
    exit;
}

$sql = "DELETE FROM courses WHERE id=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    echo "Kurs obrisan!";
} else {
    echo "Greška pri brisanju kursa!";
}
?>