<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Kasir Minimarket - Data Produk</title>
    <style>
        body {
            background: linear-gradient(135deg, #0033cc, #ff4d4d);
            background-attachment: fixed;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container { width: 95%; margin: auto; padding-top: 30px; }
        h2 { font-size: 38px; text-align: center; color: white; }
        .btn-tambah {
            background-color: #ff4d4d; color: white;
            padding: 10px 18px; border: none; border-radius: 6px;
            cursor: pointer; font-weight: bold; margin-bottom: 20px;
        }
        .btn-tambah:hover { background-color: #e60000; }
        table { width: 100%; border-collapse: collapse; background: white; }
        thead { background: #002b6b; color: white; }
        th, td { padding: 12px; border: 1px solid #ddd; }
        tbody tr:hover { background: rgba(0, 102, 204, 0.20); }
        .btn-edit { background: #0275d8; padding: 6px 12px;
            color: white; border: none; border-radius: 4px; }
        .btn-edit:hover { background: #025aa5; }
        .btn-hapus { background: #d9534f; padding: 6px 12px;
            color: white; border: none; border-radius: 4px; }
        .btn-hapus:hover { background: #b52b27; }
    </style>
</head>
<body>

<div class="container">

    <h2>Data Produk Minimarket</h2>

    <a href="tambah.php">
        <button class="btn-tambah">+ Tambah Produk</button>
    </a>

    <table>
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
            $no = 1;
            $q = mysqli_query($koneksi, "SELECT * FROM produk");

            while ($data = mysqli_fetch_array($q)) {
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $data['nama_produk']; ?></td>
                <td><?= $data['harga']; ?></td>
                <td><?= $data['stok']; ?></td>

                <td>
                    <a href="edit.php?id=<?= $data['id']; ?>">
                        <button class="btn-edit">Edit</button>
                    </a>

                    <a href="hapus.php?id=<?= $data['id']; ?>"
                       onclick="return confirm('Yakin ingin menghapus?')">
                        <button class="btn-hapus">Hapus</button>
                    </a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

</div>

</body>
</html>
