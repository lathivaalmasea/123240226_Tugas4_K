<?php
require "components/session_protected.php";
require "components/components.php";
require "config/koneksi.php";

$query = "SELECT*from tim";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <?= head('Pilih Tim')  ?>
</head>

<body>
  <!-- NAVBAR -->
  <?php navbar() ?>

  <!-- CONTNET -->
  <section class="container my-5">
    <main class="d-flex justify-content-center gap-5">
      <!-- CARA 1 -->
      <!-- // BISA PAKE TEMPLATE DIBAWAH -->
      <?php
      while($data = mysqli_fetch_array($result)){
      ?>
      
      <div class="card" style="width: 22rem;">
        <img src="<?= $data['gambar_url']; ?>" class="card-img-top size-card object-fit-cover">
        <div class="card-body ">
          <h5 class="card-title text-center mb-3">
            <?= $data['nama']; ?>
          </h5>
          <div class="d-flex justify-content-center">
            <form action="pendaftaran.php" method="GET" class="w-100 d-flex justify-content-center">
              <input type="hidden" name="id_tim" value="<?= $data['id_tim']; ?>">
              <button type="submit" class="btn btn-dark">Tambahkan Peserta</button>
            </form>
          </div>
        </div>
      </div>
      <?php } ?>

    </main>

  </section>

  <?php footer() ?>
</body>

</html>