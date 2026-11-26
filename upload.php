<?php
// fungsi upload, $jenis isinya 'gambar' atau 'file'
function uploadBerkas($file, $jenis) {
    if ($file['error'] == UPLOAD_ERR_NO_FILE) {
        return '';
    }

    if ($file['error'] != UPLOAD_ERR_OK) {
        return false;
    }

    // maksimal 2 MB
    if ($file['size'] > 2 * 1024 * 1024) {
        return false;
    }

    if ($jenis == 'gambar') {
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];
        $folder = __DIR__ . '/images/';
    } else {
        $allowed = [
            'application/pdf' => 'pdf',
            'text/plain' => 'txt',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx'
        ];
        $folder = __DIR__ . '/files/';
    }

    // cek mime type asli pakai finfo
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!isset($allowed[$mime])) {
        return false;
    }

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $namaBaru = bin2hex(random_bytes(8)) . '.' . $allowed[$mime];

    if (move_uploaded_file($file['tmp_name'], $folder . $namaBaru)) {
        return $namaBaru;
    }
    return false;
}
?>
