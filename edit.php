<?php 
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM produk WHERE id='$id'");
$d = mysqli_fetch_assoc($data);

$status = ""; 

if(isset($_POST['update'])) {
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    $query = mysqli_query($koneksi, "UPDATE produk SET 
        nama_produk='$nama', 
        harga='$harga', 
        stok='$stok' 
        WHERE id='$id'
    ");

    if ($query) {
        $status = "success";
    } else {
        $status = "failed";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>

    <style>
        body {
            background: linear-gradient(135deg, #0033cc, #ff4d4d);
            background-attachment: fixed;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 430px;
            margin: 70px auto;
            background: white;
            padding: 30px 35px;
            border-radius: 12px;
            box-shadow: 0px 0px 12px rgba(0,0,0,0.25);
        }

        h2 {
            text-align: center;
            font-size: 30px;
            color: #0033cc;
            margin-bottom: 25px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
            margin-bottom: 6px;
            color: #333;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
        }

        .btn-update {
            width: 100%;
            background-color: #ff4d4d;
            padding: 14px;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
        }

        .btn-update:hover {
            background-color: #d93636;
        }

        .btn-back {
            display: block;
            width: 100%;
            background-color: #0066cc;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            color: white;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            margin-top: 12px;
        }

        .btn-back:hover {
            background-color: #004c99;
        }

    
        .popup {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            padding: 25px 40px;
            border-radius: 10px;
            font-size: 20px;
            font-weight: bold;
            display: none;
            background: white;
            box-shadow: 0px 0px 12px rgba(0,0,0,0.4);
            z-index: 9999;
        }

        .popup.success { border-left: 10px solid #28a745; color: #28a745; }
        .popup.failed  { border-left: 10px solid #dc3545; color: #dc3545; }
    </style>
</head>

<body>

<?php if ($status == "success") { ?>
    <div class="popup success" id="popup">✔ Produk berhasil diperbarui!</div>

    <script>
        document.getElementById("popup").style.display = "block";
        setTimeout(() => {
            window.location.href = "index.php";
        }, 1500);
    </script>

<?php } elseif ($status == "failed") { ?>
    <div class="popup failed" id="popup">❌ Gagal mengupdate produk!</div>

    <script>
        document.getElementById("popup").style.display = "block";
        setTimeout(() => {
            document.getElementById("popup").style.display = "none";
        }, 1500);
    </script>
<?php } ?>

<div class="container">
    <h2>Edit Produk</h2>

    <form method="POST">

        <label>Nama Produk:</label>
        <input type="text" name="nama" value="<?= $d['nama_produk'] ?>" required>

        <label>Harga:</label>
        <input type="number" name="harga" value="<?= $d['harga'] ?>" required>

        <label>Stok:</label>
        <input type="number" name="stok" value="<?= $d['stok'] ?>" required>

        <button type="submit" name="update" class="btn-update">Update Produk</button>

        <a href="index.php" class="btn-back">Kembali</a>
    </form>
</div>

</body>
</html>
