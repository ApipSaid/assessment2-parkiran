<?php
session_start();

$petugas = trim($_POST['petugas']);
$tema = $_POST['tema'];

if ($tema != 'dark') {
    $tema = 'light';
}

if ($petugas == '') {
    $_SESSION['pesan'] = "Nama petugas harus diisi.";
} else {
    // cookie disimpan 7 hari
    setcookie('petugas', $petugas, time() + (60 * 60 * 24 * 7));
    setcookie('tema', $tema, time() + (60 * 60 * 24 * 7));
    $_SESSION['pesan'] = "Pengaturan berhasil disimpan.";
}

header("Location: index.php");
?>
