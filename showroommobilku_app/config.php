<?php
/**
 * Konfigurasi Koneksi Database
 * Showroom Mobilku
 */

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'showroomobilku_db';

$koneksi = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if (!$koneksi) {
    die('<div style="font-family:sans-serif;padding:40px;color:#7a1f1f">
            <h2>Koneksi Database Gagal</h2>
            <p>' . mysqli_connect_error() . '</p>
            <p>Pastikan MySQL sudah berjalan dan database <b>showroomobilku_db</b> sudah di-import (lihat file database.sql).</p>
         </div>');
}

mysqli_set_charset($koneksi, 'utf8mb4');

// Helper: escape string sederhana
function clean($koneksi, $data) {
    return mysqli_real_escape_string($koneksi, trim($data));
}

// Helper: format rupiah
function rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}
