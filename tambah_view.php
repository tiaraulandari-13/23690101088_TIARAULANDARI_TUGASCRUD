<!DOCTYPE html>
<html>
<head><title>Tambah Produk</title></head>
<body>
    <h1>Tambah Produk Baru</h1>
    <form action="src/create.php" method="POST">
        <label>Nama Produk:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Harga:</label><br>
        <input type="number" name="price" step="0.01" required><br><br>

        <label>Stok:</label><br>
        <input type="number" name="stock" value="0"><br><br>

        <label>Deskripsi:</label><br>
        <textarea name="description"></textarea><br><br>

        <button type="submit">Simpan</button>
        <a href="index.php">Kembali</a>
    </form>
</body>
</html>