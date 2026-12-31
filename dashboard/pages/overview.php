<?php
/**
 * pages/overview.php
 * ------------------------------------------------------------------
 * Halaman pertama yang dilihat pengguna. Menampilkan ringkasan
 * seluruh penelitian: KPI utama, alur data (Data Journey), dan
 * dua grafik distribusi (RFM Rule-Based & K-Means).
 *
 * Alur file ini:
 *   1. Ambil koneksi database + jalankan query dari queries/overview_queries.php
 *   2. Ambil angka pipeline (dari config/research_constants.php) yang
 *      TIDAK tersimpan di database (lihat catatan di file tersebut)
 *   3. Render HTML memakai angka-angka itu
 *   4. Kirim data grafik ke JavaScript lewat window.__overviewData
 * ------------------------------------------------------------------
 */

require_once __DIR__ . '/../queries/overview_queries.php';

$pdo = get_db_connection();

$total_customer     = get_total_customer($pdo);
$ringkasan_rfm       = get_ringkasan_rfm($pdo);
$distribusi_segmen   = get_distribusi_segmen_rfm($pdo);
$distribusi_cluster  = get_distribusi_cluster_kmeans($pdo);

$konstanta = require __DIR__ . '/../config/research_constants.php';

$js_halaman = 'overview.js';
?>

<div class="topbar">
    <div>
        <p class="topbar__eyebrow">Ringkasan Penelitian</p>
        <h1 class="topbar__title">Overview</h1>
    </div>
    <p class="topbar__desc">
        Analisis Segmentasi Pelanggan Menggunakan Metode RFM dan K-Means
        pada Data Transaksi Retail untuk Mendukung Pengambilan Keputusan Bisnis.
    </p>
</div>

<section class="page-section">
    <div class="kpi-grid">

        <div class="kpi-card">
            <span class="kpi-card__label">Total Customer</span>
            <span class="kpi-card__value" data-countup="<?= $total_customer ?>">0</span>
            <?= render_data_source(
                'Total Customer',
                'customers',
                '',
                'COUNT(*)',
                aman(format_angka($total_customer)) . ' baris'
            ) ?>
        </div>

        <div class="kpi-card">
            <span class="kpi-card__label">Transaksi Valid</span>
            <span class="kpi-card__value" data-countup="<?= $konstanta['dataset']['total_baris_valid'] ?>">0</span>
            <?= render_data_source(
                'Transaksi Valid',
                'Hasil analisis pipeline (Python/Colab)',
                '',
                'Jumlah baris transaksi setelah preprocessing',
                'Tidak tersimpan di database (skema database bersifat customer-level, bukan transaction-level). Nilai ini adalah hasil final tahap preprocessing yang didokumentasikan.'
            ) ?>
        </div>

        <div class="kpi-card">
            <span class="kpi-card__label">Invoice Unik</span>
            <span class="kpi-card__value" data-countup="<?= $konstanta['dataset']['total_invoice_unik'] ?>">0</span>
            <?= render_data_source(
                'Invoice Unik',
                'Hasil analisis pipeline (Python/Colab)',
                '',
                'COUNT(DISTINCT Invoice) pada tahap preprocessing',
                'Tidak tersimpan di database (skema database bersifat customer-level).'
            ) ?>
        </div>

        <div class="kpi-card">
            <span class="kpi-card__label">Total Monetary</span>
            <span class="kpi-card__value" data-countup="<?= (int) $ringkasan_rfm['total_monetary'] ?>">0</span>
            <?= render_data_source(
                'Total Monetary',
                'customer_rfm',
                '',
                'SUM(Monetary)',
                aman(format_angka($total_customer)) . ' customer'
            ) ?>
        </div>

        <div class="kpi-card">
            <span class="kpi-card__label">Rata-rata Monetary</span>
            <span class="kpi-card__value"><?= aman(format_angka((float) $ringkasan_rfm['rata_monetary'], 2)) ?></span>
            <?= render_data_source(
                'Rata-rata Monetary',
                'customer_rfm',
                '',
                'AVG(Monetary)',
                aman(format_angka($total_customer)) . ' customer'
            ) ?>
        </div>

        <div class="kpi-card">
            <span class="kpi-card__label">Rata-rata Frequency</span>
            <span class="kpi-card__value"><?= aman(format_angka((float) $ringkasan_rfm['rata_frequency'], 2)) ?></span>
            <?= render_data_source(
                'Rata-rata Frequency',
                'customer_rfm',
                '',
                'AVG(Frequency)',
                aman(format_angka($total_customer)) . ' customer'
            ) ?>
        </div>

        <div class="kpi-card">
            <span class="kpi-card__label">Rata-rata Recency</span>
            <span class="kpi-card__value"><?= aman(format_angka((float) $ringkasan_rfm['rata_recency'], 2)) ?> hari</span>
            <?= render_data_source(
                'Rata-rata Recency',
                'customer_rfm',
                '',
                'AVG(Recency)',
                aman(format_angka($total_customer)) . ' customer'
            ) ?>
        </div>

    </div>
</section>

<section class="page-section">
    <h2 class="section-title">Data Journey</h2>
    <p class="section-desc">
        Alur data mulai dari transaksi mentah hingga menjadi dua bentuk segmentasi pelanggan.
    </p>

    <ol class="journey">
        <li class="journey__step">
            <span class="journey__number">1</span>
            <div>
                <strong><?= aman(format_angka($konstanta['dataset']['total_baris_mentah'])) ?></strong>
                <span>transaksi mentah</span>
            </div>
        </li>
        <li class="journey__step">
            <span class="journey__number">2</span>
            <div>
                <strong>Preprocessing</strong>
                <span>missing ID, cancellation, qty/price ≤ 0, duplikat, kode non-produk</span>
            </div>
        </li>
        <li class="journey__step">
            <span class="journey__number">3</span>
            <div>
                <strong><?= aman(format_angka($konstanta['dataset']['total_baris_valid'])) ?></strong>
                <span>transaksi valid</span>
            </div>
        </li>
        <li class="journey__step">
            <span class="journey__number">4</span>
            <div>
                <strong><?= aman(format_angka($total_customer)) ?></strong>
                <span>customer (agregasi RFM)</span>
            </div>
        </li>
        <li class="journey__step">
            <span class="journey__number">5</span>
            <div>
                <strong>RFM Rule-Based</strong>
                <span>8 pola/segmen dari kombinasi R, F, M</span>
            </div>
        </li>
        <li class="journey__step">
            <span class="journey__number">6</span>
            <div>
                <strong>K-Means (K=<?= $konstanta['kmeans_k_terpilih'] ?>)</strong>
                <span>4 cluster dari fitur RFM yang ditransformasi &amp; distandardisasi</span>
            </div>
        </li>
        <li class="journey__step">
            <span class="journey__number">7</span>
            <div>
                <strong>Comparison</strong>
                <span>Cramer's V &amp; ARI antara dua metode segmentasi</span>
            </div>
        </li>
    </ol>
</section>

<section class="page-section">
    <div class="chart-grid">

        <div class="chart-card">
            <div class="chart-card__head">
                <h3>Distribusi 8 Segmen RFM Rule-Based</h3>
                <?= render_data_source(
                    'Distribusi Segmen RFM',
                    'customer_rfm',
                    'customer_rfm.RFM_Segment_ID = rfm_segment_ref.RFM_Segment_ID',
                    'COUNT(Customer_ID) GROUP BY RFM_Segment_ID',
                    aman(format_angka($total_customer)) . ' customer'
                ) ?>
            </div>
            <div id="chart-rfm-overview" class="chart-canvas"></div>
        </div>

        <div class="chart-card">
            <div class="chart-card__head">
                <h3>Distribusi 4 Cluster K-Means</h3>
                <?= render_data_source(
                    'Distribusi Cluster K-Means',
                    'kmeans_clusters',
                    'kmeans_clusters.KMeans_Cluster = kmeans_cluster_ref.KMeans_Cluster',
                    'COUNT(Customer_ID) GROUP BY KMeans_Cluster',
                    aman(format_angka($total_customer)) . ' customer'
                ) ?>
            </div>
            <div id="chart-kmeans-overview" class="chart-canvas"></div>
        </div>

    </div>
</section>

<script>
    // Data ini dihasilkan oleh query PHP di atas, dikirim ke overview.js
    // sebagai satu objek supaya jelas: grafik yang dirender JS berasal
    // langsung dari hasil query database pada request ini, bukan data statis.
    window.__overviewData = {
        segmenRfm: <?= json_encode($distribusi_segmen, JSON_UNESCAPED_UNICODE) ?>,
        clusterKmeans: <?= json_encode($distribusi_cluster, JSON_UNESCAPED_UNICODE) ?>
    };
</script>
