<?php require 'src/db/connection.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Inventory System</title>
</head>
<body>
    <h1>Daftar Produk</h1>
    <a href="tambah_view.php">[+] Tambah Produk</a>
    <br><br>
    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM products ORDER BY id DESC";
            $result = mysqli_query($conn, $query);
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['name']); ?></td>
                <td>Rp <?= number_format($row['price'], 0, ',', '.'); ?></td>
                <td><?= $row['stock']; ?></td>
                <td>
                    <a href="edit_view.php?id=<?= $row['id']; ?>">Edit</a> | 
                    <a href="src/delete.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>