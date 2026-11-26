<?php
session_start();
require 'kendaraan.php';

// data awal dari assessment 1, dimasukin ke session kalau belum ada
if (!isset($_SESSION['parkir'])) {
    $_SESSION['parkir'] = [
        ['jenis' => 'mobil', 'plat' => 'B 1234 ABC', 'pemilik' => 'Budi', 'info' => 4, 'masuk' => date('H:i'), 'gambar' => '', 'file' => ''],
        ['jenis' => 'motor', 'plat' => 'B 5678 XYZ', 'pemilik' => 'Siti', 'info' => 'Matik', 'masuk' => date('H:i'), 'gambar' => '', 'file' => ''],
    ];
}

// ambil cookie petugas & tema
if (isset($_COOKIE['petugas'])) {
    $petugas = $_COOKIE['petugas'];
} else {
    $petugas = '';
}

if (isset($_COOKIE['tema']) && $_COOKIE['tema'] == 'dark') {
    $tema = 'dark';
} else {
    $tema = 'light';
}

$pesan = '';
if (isset($_SESSION['pesan'])) {
    $pesan = $_SESSION['pesan'];
    unset($_SESSION['pesan']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Parkiran</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?= $tema ?>">

<h2>Sistem Manajemen Kendaraan Parkiran</h2>

<?php if ($petugas != ''): ?>
    <p>Petugas jaga: <b><?= htmlspecialchars($petugas) ?></b></p>
<?php else: ?>
    <p>Petugas jaga belum diisi.</p>
<?php endif; ?>

<?php if ($pesan != ''): ?>
    <p class="pesan"><?= htmlspecialchars($pesan) ?></p>
<?php endif; ?>

<div class="kotak">
    <h3>Pengaturan Petugas (Cookie)</h3>
    <form action="pengaturan.php" method="POST">
        <label>Nama Petugas</label><br>
        <input type="text" name="petugas" value="<?= htmlspecialchars($petugas) ?>" required><br>

        <label>Tema</label><br>
        <select name="tema">
            <option value="light" <?= $tema == 'light' ? 'selected' : '' ?>>Light</option>
            <option value="dark" <?= $tema == 'dark' ? 'selected' : '' ?>>Dark</option>
        </select><br>

        <button type="submit">Simpan</button>
    </form>
</div>

<div class="kotak">
    <h3>Tambah Kendaraan Masuk</h3>
    <form action="simpan.php" method="POST" enctype="multipart/form-data">
        <label>Jenis</label><br>
        <select name="jenis">
            <option value="mobil">Mobil</option>
            <option value="motor">Motor</option>
        </select><br>

        <label>Plat Nomor</label><br>
        <input type="text" name="plat" placeholder="B 1234 ABC" required><br>

        <label>Nama Pemilik</label><br>
        <input type="text" name="pemilik" required><br>

        <label>Jumlah Pintu (kalau mobil) / Tipe Motor (kalau motor)</label><br>
        <input type="text" name="info" placeholder="contoh: 4 atau Matik" required><br>

        <label>Foto Kendaraan (jpg/png/webp, opsional)</label><br>
        <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp"><br>

        <label>Dokumen STNK/Karcis (pdf/txt/docx, opsional)</label><br>
        <input type="file" name="berkas" accept=".pdf,.txt,.docx"><br>

        <button type="submit">Tambah</button>
    </form>
</div>

<div class="kotak">
    <h3>Daftar Kendaraan (<?= count($_SESSION['parkir']) ?>)</h3>
    <table>
        <tr>
            <th>No</th>
            <th>Info Kendaraan</th>
            <th>Jam Masuk</th>
            <th>Foto</th>
            <th>Dokumen</th>
        </tr>
        <?php
        $no = 1;
        foreach ($_SESSION['parkir'] as $k) {
            if ($k['jenis'] == 'mobil') {
                $obj = new Mobil($k['plat'], $k['pemilik'], $k['info']);
            } else {
                $obj = new Motor($k['plat'], $k['pemilik'], $k['info']);
            }
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($obj->displayInfo()) ?></td>
            <td><?= $k['masuk'] ?></td>
            <td>
                <?php if ($k['gambar'] != ''): ?>
                    <a href="images/<?= $k['gambar'] ?>" target="_blank">
                        <img src="images/<?= $k['gambar'] ?>" width="80">
                    </a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <td>
                <?php if ($k['file'] != ''): ?>
                    <a href="files/<?= $k['file'] ?>" target="_blank">Lihat dokumen</a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php } ?>
    </table>

    <form action="reset.php" method="POST" onsubmit="return confirm('Yakin mau reset data?')">
        <button type="submit" class="merah">Reset Data Session</button>
    </form>
</div>

</body>
</html>
