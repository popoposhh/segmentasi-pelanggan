<?php
/**
 * pages/about.php
 * ------------------------------------------------------------------
 * Ringkasan informasi penelitian: judul, tujuan, dataset, metode,
 * hasil utama, dan fungsi dashboard.
 * ------------------------------------------------------------------
 */

require_once __DIR__ . '/../queries/overview_queries.php';

$pdo = get_db_connection();
$total_customer = get_total_customer($pdo);
$konstanta = require __DIR__ . '/../config/research_constants.php';

$js_halaman = null;
?>

<div class="topbar">
    <div>
        <p class="topbar__eyebrow">Informasi</p>
        <h1 class="topbar__title">Tentang Penelitian</h1>
    </div>
</div>

<section class="page-section">
    <div class="about-card">
        <h2>Analisis Segmentasi Pelanggan Menggunakan Metode RFM dan K-Means pada Data Transaksi Retail untuk Mendukung Pengambilan Keputusan Bisnis</h2>

        <h3>Tujuan Penelitian</h3>
        <p>
            Membandingkan hasil segmentasi pelanggan antara pendekatan RFM Rule-Based dan K-Means
            pada data transaksi retail yang sama, mengukur tingkat keterkaitan kedua hasil secara
            kuantitatif, serta membahas bagaimana hasil segmentasi tersebut dapat menjadi informasi
            pendukung pengambilan keputusan bisnis.
        </p>

        <h3>Dataset</h3>
        <p>
            <?= aman($konstanta['dataset']['nama_dataset']) ?> — <?= aman(format_angka($konstanta['dataset']['total_baris_mentah'])) ?> baris
            transaksi mentah, periode <?= aman($konstanta['dataset']['rentang_tanggal_mulai']) ?> sampai
            <?= aman($konstanta['dataset']['rentang_tanggal_selesai']) ?>.
        </p>

        <h3>Metode</h3>
        <ul>
            <li>RFM Rule-Based (segmentasi berbasis ambang kategori)</li>
            <li>K-Means Clustering (K=4, dipilih melalui evaluasi Silhouette Score dan kestabilan ARI)</li>
            <li>Gaussian Naive Bayes (classifier tambahan untuk memprediksi label cluster dari fitur RFM)</li>
            <li>Perbandingan menggunakan Cramer's V dan Adjusted Rand Index</li>
        </ul>

        <h3>Hasil Utama</h3>
        <ul>
            <li><?= aman(format_angka($total_customer)) ?> customer teridentifikasi dari <?= aman(format_angka($konstanta['dataset']['total_baris_valid'])) ?> transaksi valid</li>
            <li>8 segmen RFM Rule-Based dan 4 cluster K-Means</li>
            <li>Cramer's V = <?= aman(format_angka($konstanta['comparison']['cramers_v'], 4)) ?>, ARI = <?= aman(format_angka($konstanta['comparison']['ari'], 4)) ?> antara kedua metode segmentasi</li>
            <li>Naive Bayes mencapai akurasi <?= aman(format_angka($konstanta['naive_bayes']['accuracy'] * 100, 2)) ?>% dalam memprediksi label cluster K-Means dari fitur RFM</li>
        </ul>

        <h3>Fungsi Dashboard</h3>
        <p>
            Dashboard ini adalah media visualisasi hasil penelitian yang sudah dilakukan. Seluruh
            angka yang ditampilkan berasal dari query langsung ke database MySQL (untuk data
            customer-level) atau dari dokumentasi hasil analisis (untuk metrik evaluasi model yang
            tidak tersimpan di database). Dashboard <strong>tidak menghitung ulang</strong> RFM,
            K-Means, atau Naive Bayes — seluruh model machine learning dijalankan di Google Colab,
            dan dashboard hanya membaca hasil akhirnya.
        </p>
    </div>
</section>
