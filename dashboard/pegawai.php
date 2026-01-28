<?php 

session_start(); 
?>

<h1>Dashboard Pegawai</h1>
    <p>Selamat datang, <?= $_SESSION['username']; ?></p>
    <a href="../auth/logout.php">Logout</a>