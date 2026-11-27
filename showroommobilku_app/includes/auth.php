<?php
/**
 * Auth guard.
 * Halaman yang meng-include file ini WAJIB mendefinisikan $BASE
 * ('' untuk halaman di root, '../' untuk halaman di dalam sub-folder)
 * SEBELUM melakukan include.
 */
session_start();
require_once __DIR__ . '/../config.php';

if (!isset($BASE)) { $BASE = ''; }

if (!isset($_SESSION['id_staff'])) {
    header('Location: ' . $BASE . 'login.php');
    exit;
}
