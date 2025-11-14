<?php
session_start();
require "../config/koneksi.php";

if(isset($_POST['tambah'])){
    $nama = $_POST['nama'];
    $nomer_hp = $_POST['nomer_hp'];
    $email = $_POST['email'];
    $id_tim = $_POST['id_tim'];

    if($nama == "" || $nomer_hp == "" || $email == ""){
        header("location:../pendaftaran.php?id_tim=$id_tim&status=gagal");
        exit;
    }

    if(!isset($_SESSION['id_user'])){
        header("location:../login.php?status=belum_login");
        exit;
    }

    $id_user = $_SESSION['id_user'];

    $query = "INSERT into peserta(nama, nomer_hp, email, id_tim, id_user) values('$nama', '$nomer_hp', '$email', '$id_tim', '$id_user')";
    $result = mysqli_query($koneksi, $query);

    if($result){
        header("location:../pendaftaran.php?id_tim=$id_tim&status=berhasil_tambah");
        exit;
    } else {
        header("location:../pendaftaran.php?id_tim=$id_tim&status=gagal_tambah");  
        exit;
    }
} else {
    header("location:../pendaftaran.php?status=akses_ditolak");
    exit;
}