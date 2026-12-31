<?php
/**
 * includes/header.php
 * ------------------------------------------------------------------
 * Bagian <head> dan pembuka <body>. Dimuat di awal oleh index.php
 * untuk setiap halaman.
 * ------------------------------------------------------------------
 */
$judul_halaman = $judul_halaman ?? 'Dashboard Segmentasi Pelanggan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= aman($judul_halaman) ?> — Segmentasi Pelanggan RFM & K-Means</title>

<!-- Google Fonts: Fraunces (judul & angka KPI) + Inter (teks & tabel) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- ApexCharts untuk seluruh visualisasi grafik -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.45.2/dist/apexcharts.min.js"></script>

<!-- Stylesheet proyek, dipisah per tanggung jawab -->
<link rel="stylesheet" href="assets/css/variables.css">
<link rel="stylesheet" href="assets/css/layout.css">
<link rel="stylesheet" href="assets/css/components.css">
<link rel="stylesheet" href="assets/css/pages.css">
</head>
<body>
<div class="app-shell">
