<?php
include 'session.php';
include 'db.php';

$result = $conn->query("SELECT * FROM tanaman ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tanaman - CV Diraksa Insani</title>
  <link rel="icon" href="img/logo-navbar.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/styleAdmin.css">
</head>
<body>
  <button class="btn btn-green d-md-none" id="toggleSidebar" style="margin:10px;">
    ☰ Menu
  </button>

  <div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar bg-light p-3 shadow-sm">
      <a class="navbar-brand mb-3" href="index.php">
        <img src="img/logo-navbar.png" alt="Logo" height="40">
      </a>
      <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link active fw-bold" href="tanaman.php">Tanaman</a></li>
        <li class="nav-item"><a class="nav-link" href="lahan.php">Lahan</a></li>
        <?php if ($_SESSION['role'] == 'admin'): ?>
          <li class="nav-item"><a class="nav-link" href="bobot.php">Pengaturan Bobot</a></li>
        <?php endif; ?>
      </ul>
      <div class="mt-auto">
        <a class="nav-link text-danger" href="logout.php">Logout</a>
        <a class="nav-link text-secondary" href="index.php">Kembali ke Beranda</a>
      </div>
    </div>
    
    <!-- Content -->
    <div class="content flex-grow-1 p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold">Daftar Tanaman</h3>
        <?php if ($_SESSION['role'] == 'admin'): ?>
          <!-- Tombol untuk desktop -->
          <button class="btn btn-success d-none d-md-inline-block" data-bs-toggle="modal" data-bs-target="#modalTambah">
            + Tambah Tanaman
          </button>
        <?php endif; ?>
      </div>

      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead class="table-light">
            <tr>
              <th>No</th>
              <th>Nama</th>
              <th>Curah Hujan</th>
              <th>Suhu</th>
              <th>Kelembaban</th>
              <th>Elevasi</th>
              <th>Jenis Tanah</th>
              <?php if ($_SESSION['role'] == 'admin'): ?>
                <th>Aksi</th>
              <?php endif; ?>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['curah_min'] ?> - <?= $row['curah_max'] ?> mm</td>
                <td><?= $row['suhu_min'] ?> - <?= $row['suhu_max'] ?> °C</td>
                <td><?= $row['kelembaban_min'] ?> - <?= $row['kelembaban_max'] ?>%</td>
                <td><?= $row['elevasi_min'] ?> - <?= $row['elevasi_max'] ?> mdpl</td>
                <td><?= $row['jenis_tanah'] ?></td>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                  <td>
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">Edit</button>
                      <a href="hapus_tanaman.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                  </td>
                <?php endif; ?>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>

      <!-- Tombol untuk mobile (di bawah tabel) -->
      <?php if ($_SESSION['role'] == 'admin'): ?>
        <div class="mt-3 d-md-none text-center">
          <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">
            + Tambah Tanaman
          </button>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Modal Tambah Tanaman -->
  <div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <form action="tambah_tanaman.php" method="POST" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Tanaman</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-3">
          <div class="col-md-6"><label>Nama Tanaman</label><input type="text" name="nama" class="form-control" required></div>
          <div class="col-md-3"><label>Curah Min</label><input type="number" step="0.1" name="curah_min" class="form-control" required></div>
          <div class="col-md-3"><label>Curah Max</label><input type="number" step="0.1" name="curah_max" class="form-control" required></div>
          <div class="col-md-3"><label>Suhu Min</label><input type="number" step="0.1" name="suhu_min" class="form-control" required></div>
          <div class="col-md-3"><label>Suhu Max</label><input type="number" step="0.1" name="suhu_max" class="form-control" required></div>
          <div class="col-md-3"><label>Kelembaban Min</label><input type="number" name="kelembaban_min" class="form-control" required></div>
          <div class="col-md-3"><label>Kelembaban Max</label><input type="number" name="kelembaban_max" class="form-control" required></div>
          <div class="col-md-3"><label>Elevasi Min</label><input type="number" name="elevasi_min" class="form-control" required></div>
          <div class="col-md-3"><label>Elevasi Max</label><input type="number" name="elevasi_max" class="form-control" required></div>
          <div class="col-md-6"><label>Jenis Tanah</label><input type="text" name="jenis_tanah" class="form-control" required></div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-green">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Edit Tanaman -->
  <?php
  $result = $conn->query("SELECT * FROM tanaman ORDER BY id DESC");
  while ($row = $result->fetch_assoc()): ?>
  <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <form action="edit_tanaman.php" method="POST" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Tanaman</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-3">
          <input type="hidden" name="id" value="<?= $row['id'] ?>">
          <div class="col-md-6"><label>Nama</label><input type="text" name="nama" class="form-control" value="<?= $row['nama'] ?>" required></div>
          <div class="col-md-3"><label>Curah Min</label><input type="number" step="0.1" name="curah_min" class="form-control" value="<?= $row['curah_min'] ?>" required></div>
          <div class="col-md-3"><label>Curah Max</label><input type="number" step="0.1" name="curah_max" class="form-control" value="<?= $row['curah_max'] ?>" required></div>
          <div class="col-md-3"><label>Suhu Min</label><input type="number" step="0.1" name="suhu_min" class="form-control" value="<?= $row['suhu_min'] ?>" required></div>
          <div class="col-md-3"><label>Suhu Max</label><input type="number" step="0.1" name="suhu_max" class="form-control" value="<?= $row['suhu_max'] ?>" required></div>
          <div class="col-md-3"><label>Kelembaban Min</label><input type="number" name="kelembaban_min" class="form-control" value="<?= $row['kelembaban_min'] ?>" required></div>
          <div class="col-md-3"><label>Kelembaban Max</label><input type="number" name="kelembaban_max" class="form-control" value="<?= $row['kelembaban_max'] ?>" required></div>
          <div class="col-md-3"><label>Elevasi Min</label><input type="number" name="elevasi_min" class="form-control" value="<?= $row['elevasi_min'] ?>" required></div>
          <div class="col-md-3"><label>Elevasi Max</label><input type="number" name="elevasi_max" class="form-control" value="<?= $row['elevasi_max'] ?>" required></div>
          <div class="col-md-6"><label>Jenis Tanah</label><input type="text" name="jenis_tanah" class="form-control" value="<?= $row['jenis_tanah'] ?>" required></div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-green">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
  <?php endwhile; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Toggle Sidebar
    document.getElementById('toggleSidebar').addEventListener('click', function() {
      document.querySelector('.sidebar').classList.toggle('active');
    });
  </script>
</body>
</html>