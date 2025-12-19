<?php
// Path folder tempat semua PDF disimpan
$pdfDir = __DIR__ . '/uploads';

// Cek apakah folder ada
if (!is_dir($pdfDir)) {
    die("Folder uploads tidak ditemukan.");
}

// Ambil semua file PDF
$pdfFiles = glob($pdfDir . '/*.pdf');

// Kalau tidak ada PDF
if (empty($pdfFiles)) {
    die("Tidak ada file PDF untuk didownload.");
}

// Nama ZIP final
$zipFile = __DIR__ . '/all_medical_records.zip';

// Hapus ZIP lama jika ada
if (file_exists($zipFile)) {
    unlink($zipFile);
}

// Buat ZIP baru
$zip = new ZipArchive();
if ($zip->open($zipFile, ZipArchive::CREATE) !== TRUE) {
    die("Gagal membuat ZIP file.");
}

// Masukkan semua PDF ke ZIP
foreach ($pdfFiles as $file) {
    $zip->addFile($file, basename($file));
}

$zip->close();

// Kirim ZIP ke browser
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="all_medical_records.zip"');
header('Content-Length: ' . filesize($zipFile));

readfile($zipFile);

// Hapus ZIP setelah selesai di-download
unlink($zipFile);
exit;
