<?php
session_start();
require "../config/koneksi.php";

// Untuk Login
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "" || $password == ""){
        header("location:../login.php?status=gagal_login");
        exit;
    }

    $query = "SELECT*from users where username = '$username' and password = '$password'";
    $result = mysqli_query($koneksi, $query);

    if(mysqli_num_rows($result) > 0){
        $data = mysqli_fetch_assoc($result);

        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['username'] = $data['username'];

        header("location:../index.php");
        exit;
    } else {
        header("location:../login.php?status=gagal_login");
        exit;
    }
}

// Untuk Register
if(isset($_POST['register'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if($username == "" || $password == "" || $confirm == ""){
        header("location:../register.php?status=gagal_mendaftar");
        exit;
    }

    if($password != $confirm){
        header("location:../register.php?status=password_tidak_sama");
        exit;
    }

    $queryCheck = "SELECT*from users where username = '$username'";
    $resultCheck = mysqli_query($koneksi, $queryCheck);

    if(mysqli_num_rows($resultCheck) > 0){
        header("location:../register.php?status=gagal_mendaftar");
        exit;
    }
    
    $query = "INSERT into users(username, password) values('$username', '$password')";
    $result = mysqli_query($koneksi, $query);

    if($result){
        header("location:../login.php?status=berhasil_mendaftar");
        exit;
    } else {
        echo mysqli_error($koneksi);
        exit;
    }
}