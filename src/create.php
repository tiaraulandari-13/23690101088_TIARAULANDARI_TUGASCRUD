<?php
require 'db/connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $description = $_POST['description'];

    if (!empty($name) && $price > 0) {
        $stmt = mysqli_prepare($conn, "INSERT INTO products (name, price, stock, description) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sdis", $name, $price, $stock, $description);
        
        if (mysqli_stmt_execute($stmt)) {
            header("Location: ../index.php");
        } else {
            echo "Gagal: " . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    }
}
?>