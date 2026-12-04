<?php
session_start();
// Periksa status login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}
require_once __DIR__ . '/config/koneksi.php';
require_once 'config/koneksi.php';
include 'pages/layout.php';
?>