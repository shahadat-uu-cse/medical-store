<?php
// ========================================================
// SECTION 1: BASIC DATABASE CONNECTION
// [EDIT HERE] Change "medical_store" if your database name is different
// ========================================================
$conn = mysqli_connect("localhost", "root", "", "medical_store");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>