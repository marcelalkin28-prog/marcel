<?php
include 'database.php';

$name = $_POST['name'];
$email = $_POST['email'];

$sql = "INSERT INTO client (nom, email) VALUES ('$name', '$email')";

if ($conn->query($sql) === TRUE) {
    echo "succes";
}else{
    echo "error". $conn->error;
}
$conn->close();
?>