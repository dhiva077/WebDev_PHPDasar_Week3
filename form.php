<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Data Meow Adult</title>
  <style>
    body {
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #f9f9f9, #f1f5ff);
      margin: 0;
      padding: 0;
      color: #333;
    }

    header {
      text-align: center;
      padding: 20px;
      background: #6c63ff;
      color: white;
      border-radius: 0 0 20px 20px;
    }

    h1 {
      margin: 0;
      font-size: 26px;
    }

    .container {
      width: 90%;
      max-width: 600px;
      margin: 30px auto;
      background: white;
      padding: 25px;
      border-radius: 20px;
      box-shadow: 0px 6px 15px rgba(0,0,0,0.1);
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    label {
      font-weight: bold;
      margin-bottom: 5px;
    }

    input[type="text"], input[type="file"] {
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 10px;
      outline: none;
      transition: 0.3s;
    }

    input[type="text"]:focus {
      border-color: #6c63ff;
      box-shadow: 0 0 5px rgba(108,99,255,0.3);
    }

    .btn-submit {
      padding: 10px;
      border: none;
      border-radius: 12px;
      background: #6c63ff;
      color: white;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn-submit:hover {
      background: #574bd6;
      transform: scale(1.05);
    }

    .back-link {
      display: inline-block;
      margin-top: 15px;
      text-decoration: none;
      color: #6c63ff;
      font-weight: bold;
    }

    .back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <header>
    <h1>Tambah Data Meow Adult</h1>
  </header>

  <div class="container">
    <form method="POST" enctype="multipart/form-data">
      <div>
        <label>Nama:</label>
        <input type="text" name="nama" required>
      </div>

      <div>
        <label>Warna:</label>
        <input type="text" name="warna" required>
      </div>

      <div>
        <label>Jenis:</label>
        <input type="text" name="jenis" required>
      </div>

      <div>
        <label>Umur:</label>
        <input type="text" name="umur" required>
      </div>

      <div>
        <label>Status:</label>
        <input type="text" name="status" required>
      </div>

      <div>
        <label>Foto:</label>
        <input type="file" name="foto" required>
      </div>

      <button type="submit" name="submit" class="btn-submit">Simpan</button>
    </form>

    <a href="menampilkan.php" class="back-link">← Kembali ke Data</a>
  </div>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
    $nama   = $_POST['nama'];
    $warna  = $_POST['warna'];
    $jenis  = $_POST['jenis'];
    $umur   = $_POST['umur'];
    $status = $_POST['status'];

    $foto   = $_FILES['foto']['name'];
    $temp   = $_FILES['foto']['tmp_name'];
    $folder = "img/";

    if (move_uploaded_file($temp, $folder . $foto)) {
        $sql = "INSERT INTO MeowAdult (nama, warna, jenis, umur, status, foto)
                VALUES ('$nama','$warna','$jenis','$umur','$status','$foto')";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Data berhasil disimpan!'); window.location='menampilkan.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Upload foto gagal!";
    }
}
?>
