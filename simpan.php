<?php
session_start();
require 'upload.php';

$jenis = $_POST['jenis'];
$plat = strtoupper(trim($_POST['plat']));
$pemilik = trim($_POST['pemilik']);
$info = trim($_POST['info']);

if ($plat == '' || $pemilik == '' || $info == '') {
    $_SESSION['pesan'] = "Data kendaraan belum lengkap.";
    header("Location: index.php");
    exit;
}

$gambar = uploadBerkas($_FILES['gambar'], 'gambar');
if ($gambar === false) {
    $_SESSION['pesan'] = "Foto gagal diupload. Harus jpg/png/webp dan maks 2 MB.";
    header("Location: index.php");
    exit;
}

$berkas = uploadBerkas($_FILES['berkas'], 'file');
if ($berkas === false) {
    $_SESSION['pesan'] = "Dokumen gagal diupload. Harus pdf/txt/docx dan maks 2 MB.";
    header("Location: index.php");
    exit;
}

$_SESSION['parkir'][] = [
    'jenis' => $jenis,
    'plat' => $plat,
    'pemilik' => $pemilik,
    'info' => $info,
    'masuk' => date('H:i'),
    'gambar' => $gambar,
    'file' => $berkas
];

$_SESSION['pesan'] = "Kendaraan $plat berhasil ditambahkan.";
header("Location: index.php");
?>
