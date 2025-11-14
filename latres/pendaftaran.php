<?php
require "components/session_protected.php";
require "components/components.php";
require "config/koneksi.php";

$id_tim = $_GET['id_tim'];

$queryTim = "SELECT*from tim where id_tim = $id_tim";
$resultTim = mysqli_query($koneksi, $queryTim);
$tim = mysqli_fetch_assoc($resultTim);

$queryPeserta = "SELECT*from peserta where id_tim = '$id_tim'";
$resultPeserta = mysqli_query($koneksi, $queryPeserta);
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
      <div class="w-25">
        <div class="mb-2">
          <img src="<?= $tim['gambar_url']; ?>" alt="tim" class="object-fit-cover w-100 rounded mb-2 border">
          <p class="m-0 fw-semibold fs-4"><?= $tim['nama']; ?></p>
        </div>
        <!-- FORM -->
        <hr>
        <h5>Tambah Data peserta</h5>
        <form action="logic/create.data.php" method="POST">
          <!-- HIDDEN INPUT -->
          <input type="hidden" name="id_tim" value="<?= $id_tim ?>">
          
          <div class="mb-3">
            <label for="nama" class="form-label">Nama : </label>
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan Nama" required>
          </div>
          <div class="mb-3">
            <label for="nomer_hp" class="form-label">Nomor Handphone : </label>
            <input type="text" class="form-control" id="nomer_hp" name="nomer_hp" placeholder="Masukkan Nomor Handphone" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email : </label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan Email" required>
          </div>
          <button type="submit" name="tambah" class="btn btn-dark">Tambah Data</button>
        </form>
      </div>
      <!-- SIIS KANAN -->
      <div class="flex-grow-1">
        <h3 class="mb-2">Data Tim - <?= $tim['nama']; ?></h3>
        <div class="d-flex flex-column gap-2">
          <!-- TABEL -->
          <table class="table table-striped">
            <thead>
              <tr>
                <th scope="col">No</th>
                <th scope="col">Nama</th>
                <th scope="col">No Hp</th>
                <th scope="col">Email</th>
                <th scope="col">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <!-- LOOP -->
              <?php
              $no = 1;
              if(mysqli_num_rows($resultPeserta) > 0){
                while($data = mysqli_fetch_array($resultPeserta)){
              ?>
              <tr>
                <th><?= $no++; ?></th>
                <td><?= $data['nama']; ?></td>
                <td><?= $data['nomer_hp']; ?></td>
                <td><?= $data['email']; ?></td>
                <td>
                  <?php if($data['id_user'] == $_SESSION['id_user']) : ?>
                  <a href="edit.php?id=<?= $data['id_peserta']; ?>&id_tim=<?= $id_tim; ?>" class="btn btn-outline-secondary btn-sm ">Edit</a>
                  <a href="logic/delete.data.php?id=<?= $data['id_peserta']; ?>&id_tim=<?= $id_tim; ?>" class="btn btn-dark btn-sm">Hapus</a>
                  <?php endif; ?>
                </td>
              </tr>
              <?php
                }
              } else {
                echo '<tr><td colspan="5" class="text-center">Tidak ada Data</td></tr>';
              } ?>
                <!-- END LOOP -->
            </tbody>
          </table>
          <!-- END TABEL -->
        </div>
      </div>
    </div>
  </section>

</body>

</html>