<?php 
require 'db/connection.php';

$id = $_POST['id']; // 
$nama = $_POST['name'];
$price = $_POST['price'];
$stock = $_POST['stock'];
$description = $_POST['description'];

$query = "UPDATE products SET name='$nama', price='$price', stock='$stock', description='$description' WHERE id=$id";

if (mysqli_query($conn, $query)) {
    header("location: ../index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>