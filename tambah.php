<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>

    <style>
        body {
            background: linear-gradient(135deg, #0033cc, #ff4d4d);
            background-attachment: fixed;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 450px;
            margin: 60px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0px 0px 12px rgba(0,0,0,0.3);
        }

        h2 {
            text-align: center;
            color: #002b6b;
            font-size: 28px;
            margin-bottom: 25px;
        }

        label {
            font-size: 16px;
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
            color: #0033cc;
        }

        input {
            width: 95%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .btn-submit {
            width: 100%;
            background-color: #ff4d4d;
            padding: 12px;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-submit:hover {
            background-color: #cc0000;
        }

        .btn-back {
            width: 100%;
            text-align: center;
            display: block;
            background-color: #0275d8;
            padding: 10px;
            margin-top: 12px;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .btn-back:hover {
            background-color: #025aa5;
        }

    </style>

</head>
<body>

<div class="container">
    <h2>Tambah Produk</h2>

    <form method="POST">

        <label>Nama Produk:</label>
        <input type="text" name="nama_produk" required>

        <label>Harga:</label>
        <input type="number" name="harga" required>

        <label>Stok:</label>
        <input type="number" name="stok" required>

        <button type="submit" name="simpan" class="btn-submit">Simpan Produk</button>
        <a href="index.php" class="btn-back">Kembali</a>

    </form>
</div>

<?php
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query($koneksi, "INSERT INTO produk VALUES('', '$nama', '$harga', '$stok')");

    echo "<script>
        alert('Produk berhasil ditambahkan!');
        window.location='index.php';
    </script>";
}
?>

</body>
</html>
