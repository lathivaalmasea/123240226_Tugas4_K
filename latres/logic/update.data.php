<?php
require "../components/session_protected.php";
require "../config/koneksi.php";

if(isset($_POST['update'])){
    $id_peserta = $_POST['id_peserta'];
    $nama = $_POST['nama'];
    $nomer_hp = $_POST['nomer_hp'];
    $email = $_POST['email'];
    $id_tim = $_POST['id_tim'];
    $id_user = $_SESSION['id_user'];

    $query = "SELECT id_user from peserta where id_peserta = $id_peserta";
    $result = mysqli_query($koneksi, $query);
    $data = mysqli_fetch_assoc($result);

    if($data && $data['id_user'] == $id_user){
        $query = "UPDATE peserta set nama = '$nama', nomer_hp = '$nomer_hp', email = '$email' where id_peserta = '$id_peserta'";
        mysqli_query($koneksi, $query);

        header("location:../pendaftaran.php?id_tim=$id_tim&status=berhasil_update");
        exit;
    } else {
        header("location:../pendaftaran.php?id_tim=$id_tim&status=tidak_berhak_update");
        exit; 
    }
} 
?>