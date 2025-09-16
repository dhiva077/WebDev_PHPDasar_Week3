<?php
include 'koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM MeowAdult ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Meow Adult</title>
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
      width: 95%;
      max-width: 1000px;
      margin: 30px auto;
      background: white;
      padding: 25px;
      border-radius: 20px;
      box-shadow: 0px 6px 15px rgba(0,0,0,0.1);
    }

    .btn-add {
      display: inline-block;
      padding: 10px 20px;
      margin-bottom: 20px;
      background: #6c63ff;
      color: white;
      text-decoration: none;
      border-radius: 12px;
      font-weight: bold;
      transition: 0.3s;
    }

    .btn-add:hover {
      background: #574bd6;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    table th, table td {
      padding: 12px 15px;
      border-bottom: 1px solid #ddd;
      text-align: center;
    }

    table th {
      background: #6c63ff;
      color: white;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    img {
      border-radius: 10px;
      box-shadow: 0px 3px 8px rgba(0,0,0,0.1);
    }

    .btn {
      padding: 6px 12px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-weight: bold;
      text-decoration: none;
      margin: 2px;
      display: inline-block;
      transition: 0.3s;
    }

    .btn-edit { background: #00b894; color: white; }
    .btn-delete { background: #d63031; color: white; }

    .btn:hover {
      opacity: 0.85;
      transform: scale(1.05);
    }
  </style>
</head>
<body>
  <header>
    <h1>Data Majikannya Dhiva</h1>
  </header>

  <div class="container">
    <a href="form.php" class="btn-add">+ Tambah Data Baru</a>

    <table>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Warna</th>
        <th>Jenis</th>
        <th>Umur</th>
        <th>Status</th>
        <th>Foto</th>
        <th>Aksi</th>
      </tr>
      <?php $no=1; while ($row = mysqli_fetch_assoc($result)) { ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['warna']) ?></td>
        <td><?= htmlspecialchars($row['jenis']) ?></td>
        <td><?= htmlspecialchars($row['umur']) ?></td>
        <td><?= htmlspecialchars($row['status']) ?></td>
        <td><img src="img/<?= htmlspecialchars($row['foto']) ?>" width="90"></td>
        <td>
          <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
          <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-delete" onclick="return confirm('Yakin hapus data ini?')">Delete</a>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>
</body>
</html>
