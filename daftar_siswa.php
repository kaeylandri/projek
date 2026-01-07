<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Data Siswa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body { 
      background-color: #f9f9f9; 
      font-family: 'Segoe UI', sans-serif;
    }
    .container {
      background: white;
      padding: 30px;
      margin-top: 50px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      width: 900px;
    }
    h3 {
      font-weight: bold;
      margin-bottom: 30px;
    }
    .table th, .table td {
      vertical-align: middle;
    }
    .btn-custom {
      border: 1px solid #888;
      background: linear-gradient(to bottom, #f5f5f5, #d9d9d9);
      box-shadow: 0 2px 3px rgba(0,0,0,0.1);
      font-weight: 500;
      color: #333;
    }
    .btn-custom:hover {
      background: #cfcfcf;
    }
    .top-btn {
      float: right;
      margin-bottom: 10px;
      border: 1px solid #999;
      background: linear-gradient(to bottom, #e6e6e6, #cccccc);
      font-weight: 600;
    }
  </style>
</head>
<body>

<div class="container">
  <h3>Daftar Data Siswa</h3>

  <a href="tambah_siswa.php" class="btn top-btn">+ Siswa</a>

  <table class="table table-bordered mt-4">
    <thead class="table-secondary text-center">
      <tr>
        <th style="width: 150px;">NIS</th>
        <th>Nama Siswa</th>
        <th style="width: 150px;">Kota</th>
        <th style="width: 200px;">Aksi</th>
      </tr>
    </thead>
    <tbody class="align-middle text-center">
      <?php
      $result = $conn->query("SELECT nis, nama_siswa, kota FROM siswa_ujikom ORDER BY nama_siswa ASC");
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "
          <tr>
            <td>{$row['nis']}</td>
            <td>{$row['nama_siswa']}</td>
            <td>{$row['kota']}</td>
            <td>
              <a href='detail_siswa.php?nis={$row['nis']}' class='btn btn-custom btn-sm'>Detail</a>
              <a href='edit_siswa.php?nis={$row['nis']}' class='btn btn-custom btn-sm'>Edit</a>
              <a href='?hapus={$row['nis']}' class='btn btn-custom btn-sm' onclick=\"return confirm('Yakin ingin menghapus data ini?')\">Hapus</a>
            </td>
          </tr>";
        }
      } else {
        echo "<tr><td colspan='4' class='text-center text-muted'>Belum ada data siswa.</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<?php
// Fungsi hapus data
if (isset($_GET['hapus'])) {
  $nis = $_GET['hapus'];
  $conn->query("DELETE FROM siswa_ujikom WHERE nis='$nis'");
  echo "<script>alert('Data berhasil dihapus!');window.location='daftar_siswa.php';</script>";
}
?>

</body>
</html>
