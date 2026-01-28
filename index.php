<?php
session_start();

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: dashboard/admin.php");
    } elseif ($_SESSION['role'] == 'pengurus') {
        header("Location: dashboard/pengurus.php");
    } else {
        header("Location: dashboard/pegawai.php");
    }
} else {
    header("Location: auth/register.php");
}
exit;
