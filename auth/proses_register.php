<?php
include "../config/koneksi.php";

$nama     = $_POST['nama'];
$email    = $_POST['email'];
$username = $_POST['username'];
$password = $_POST['password']; // TANPA hash
$role     = $_POST['role'];

$sql = "INSERT INTO users (nama, email, username, password, role)
        VALUES ('$nama', '$email', '$username', '$password', '$role')";

if (mysqli_query($conn, $sql)) {
    // ALERT BERHASIL
    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <title>Register Berhasil</title>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Registrasi Berhasil 🎉',
                text: 'Akun kamu berhasil dibuat!',
                confirmButtonColor: '#4f46e5'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'login.php';
                }
            });
        </script>
    </body>
    </html>
    ";
} else {
    // ALERT GAGAL
    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <title>Register Gagal</title>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Registrasi Gagal ❌',
                text: 'Terjadi kesalahan saat menyimpan data!',
                confirmButtonColor: '#ef4444'
            });
        </script>
    </body>
    </html>
    ";
}
?>
