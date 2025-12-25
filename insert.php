<?php
include 'db.php';

if (!isset($_POST['name']) || empty($_POST['name'])) {
    die("Name is required");
}

$name = $_POST['name'];
$sql = "INSERT INTO users (name) VALUES ('$name')";

if ($conn->query($sql) === TRUE) {
    echo "Inserted Successfully";
} else {
    echo "Insert failed";
}
?>
