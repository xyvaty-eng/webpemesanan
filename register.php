<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_hp    = mysqli_real_escape_string($koneksi, $_POST['phone']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $confirm  = mysqli_real_escape_string($koneksi, $_POST['confirm_password']);

    if (empty($nama) || empty($email) || empty($no_hp) || empty($password) || empty($confirm)) {
        echo "<script>alert('Semua field harus diisi!'); window.location='login.php';</script>";
        exit;
    }

    if ($password !== $confirm) {
        echo "<script>alert('Konfirmasi password tidak cocok!'); window.location='login.php';</script>";
        exit;
    }

    // Cek email dan no_hp
    $check_email = mysqli_query($koneksi, "SELECT * FROM user WHERE email='$email'");
    $check_no_hp = mysqli_query($koneksi, "SELECT * FROM user WHERE no_hp='$no_hp'");
    if (mysqli_num_rows($check_email) > 0) {
        echo "<script>alert('Email sudah terdaftar!'); window.location='login.php';</script>";
        exit;
    }
    if (mysqli_num_rows($check_no_hp) > 0) {
        echo "<script>alert('Nomor telepon sudah digunakan!'); window.location='login.php';</script>";
        exit;
    }

    // Hash password
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO user (nama, email, no_hp, password) VALUES ('$nama', '$email', '$no_hp', '$password_hashed')";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan saat registrasi.'); window.location='login.php';</script>";
    }
}
?>
