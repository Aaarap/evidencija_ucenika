<?php
$conn = mysqli_connect("localhost", "root", "", "evidencija_ucenika");

if (!$conn) {
    die("Greška pri konekciji na bazu!");
}
?>