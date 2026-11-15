<?php

$conn = new mysqli(
    "localhost",
    "root",
    "1234",
    "CampusConcernDB",
    3306
);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

?>