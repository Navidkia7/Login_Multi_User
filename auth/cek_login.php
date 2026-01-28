<?php
session_start();
include "../config/koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];
$role     = $_POST['role'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$data = mysqli_fetch_assoc($query);

echo "<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
</head>
<body>";

if ($data) {

    // CEK PASSWORD
    if ($password == $data['password']) {

        // CEK ROLE
        if ($role == $data['role']) {

            $_SESSION['username'] = $data['username'];
            $_SESSION['role']     = $data['role'];

            // TENTUKAN REDIRECT
            if ($data['role'] == 'admin') {
                $redirect = "../dashboard/admin.php";
            } elseif ($data['role'] == 'pengurus') {
                $redirect = "../dashboard/pengurus.php";
            } else {
                $redirect = "../dashboard/pegawai.php";
            }

            // ALERT BERHASIL
            echo "
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Login Berhasil 🎉',
                    text: 'Selamat datang, {$data['username']}!',
                    confirmButtonColor: '#4f46e5'
                }).then(() => {
                    window.location.href = '$redirect';
                });
            </script>
            ";

        } else {
            // ROLE SALAH
            echo "
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Login Gagal ❌',
                    text: 'Role tidak sesuai dengan akun!',
                    confirmButtonColor: '#ef4444'
                }).then(() => {
                    window.history.back();
                });
            </script>
            ";
        }

    } else {
        // PASSWORD SALAH
        echo "
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal ❌',
                text: 'Password salah!',
                confirmButtonColor: '#ef4444'
            }).then(() => {
                window.history.back();
            });
        </script>
        ";
    }

} else {
    // USERNAME TIDAK ADA
    echo "
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Login Gagal ❌',
            text: 'Username tidak ditemukan!',
            confirmButtonColor: '#ef4444'
        }).then(() => {
            window.history.back();
        });
    </script>
    ";
}

echo "</body></html>";
?>
