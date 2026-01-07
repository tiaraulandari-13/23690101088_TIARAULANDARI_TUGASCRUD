<?php 
require 'src/db/connection.php';
$id = $_GET['id'];
$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head><title>Edit Produk</title></head>
<body>
    <h1>Edit Produk</h1>
    <form action="src/update.php" method="POST">
        <input type="hidden" name="id" value="<?= $product['id']; ?>">
        <label>Nama Produk:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']); ?>" required><br><br>
        
        <label>Harga:</label><br>
        <input type="number" name="price" value="<?= $product['price']; ?>" required><br><br>
        
        <label>Stok:</label><br>
        <input type="number" name="stock" value="<?= $product['stock']; ?>"><br><br>
        
        <label>Deskripsi:</label><br>
        <textarea name="description"><?= htmlspecialchars($product['description']); ?></textarea><br><br>
        
        <button type="submit">Update</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>