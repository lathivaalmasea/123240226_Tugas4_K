<?php
require "../components/session_protected.php";
require "../config/koneksi.php";

$id_peserta = $_GET['id'];
$id_tim = $_GET['id_tim'];
$id_user = $_SESSION['id_user'];

$query = "SELECT id_user from peserta where id_peserta = '$id_peserta'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if ($data && $data['id_user'] == $id_user) {
    $query = "DELETE from peserta where id_peserta = '$id_peserta'";
    mysqli_query($koneksi, $query);

    header("location:../pendaftaran.php?id_tim=$id_tim&status=berhasil_hapus");
    exit;
} else {
    header("location:../pendaftaran.php?id_tim=$id_tim&status=tidak_berhak_hapus");
    exit;
}
?>