<?php
require "components/session_protected.php";
require "components/components.php";
require "config/koneksi.php";

$id_peserta = $_GET['id'];

$query = "SELECT * from peserta where id_peserta ='$id_peserta'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

$id_tim = $data['id_tim'];

$queryTim = "SELECT * from tim where id_tim='$id_tim'";
$resultTim = mysqli_query($koneksi, $queryTim);
$tim = mysqli_fetch_assoc($resultTim);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <?= head('Pilih Tim')  ?> 
</head>

<body>
  <!-- NAVBAR -->
  <?php navbar() ?>

  <!-- CONTENT -->
  <section class="container mt-3 w-100">
    <div class="d-flex gap-3 bg-body-secondary p-3">
      <!-- SISI KIRI -->
      <div class="w-35">
        <div class="mb-2">
          <img src="<?= $tim['gambar_url']; ?>" alt="tim" class="object-fit-cover w-100 rounded mb-2 border">
          <p class="m-0 fw-semibold fs-4"><?= $tim['nama']; ?></p>
        </div>
      </div>
      <!-- SISI KANAN -->
      <div class="flex-grow-1">
        <a href="pendaftaran.php?id_tim=<?= $id_tim ?>"><button class="btn btn-dark mb-3">Kembali</button></a>
        <h3 class="mb-2">Update Data Peserta Tim <?= $tim['nama'] ?></h3>
        <form action="logic/update.data.php" method="POST">
          <!-- HIDDEN INPUT -->
          <input type="hidden" name="id_peserta" value="<?= $data['id_peserta']; ?>">
          <input type="hidden" name="id_tim" value="<?= $id_tim; ?>">
          <div class="mb-3">
            <label for="nama" class="form-label">Nama : </label>
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama" value="<?= $data['nama']; ?>" required>
          </div>
          <div class="mb-3">
            <label for="nomer_hp" class="form-label">Nomer Handphone : </label>
            <input type="text" class="form-control" id="nomer_hp" name="nomer_hp" placeholder="Masukkan nomor hp" value="<?= $data['nomer_hp']; ?>" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email : </label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email"  value="<?= $data['email']; ?>" required>
          </div>
          <button type="submit" name="update" class="btn btn-dark">Update Data Peserta</button>
        </form>
      </div>
    </div>
  </section>

</body>

</html>