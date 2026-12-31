<?php
/**
 * pages/comparison.php
 * ------------------------------------------------------------------
 * Perbandingan RFM Rule-Based vs K-Means: heatmap interaktif 8x4,
 * crosstab, dan ukuran asosiasi/kesamaan (Cramer's V, ARI).
 * ------------------------------------------------------------------
 */

require_once __DIR__ . '/../queries/comparison_queries.php';

$pdo = get_db_connection();

$crosstab           = get_crosstab_rfm_kmeans($pdo);
$kombinasi_terbesar  = get_kombinasi_terbesar($pdo);
$konstanta           = require __DIR__ . '/../config/research_constants.php';

$js_halaman = 'comparison.js';
?>

<div class="topbar">
    <div>
        <p class="topbar__eyebrow">Comparison</p>
        <h1 class="topbar__title">RFM × K-Means</h1>
    </div>
    <p class="topbar__desc">
        Mengukur keterkaitan dan perbedaan antara dua hasil segmentasi yang dibentuk dengan
        pendekatan berbeda pada data yang sama.
    </p>
</div>

<!-- RFM x KMEANS (INTRO) -->
<section class="page-section" id="rfm-x-kmeans">
    <h2 class="section-title">RFM Rule-Based × K-Means</h2>
    <p class="section-desc">
        RFM Rule-Based membagi customer berdasarkan ambang kategori tetap pada tiap dimensi
        (menghasilkan 8 segmen), sedangkan K-Means membagi berdasarkan kedekatan jarak pada
        ruang tiga dimensi sekaligus (menghasilkan 4 cluster). Kedua hasil dibandingkan untuk
        melihat sejauh mana pengelompokan customer oleh kedua metode saling terkait.
    </p>
</section>

<!-- HEATMAP -->
<section class="page-section" id="heatmap">
    <h2 class="section-title">Heatmap Persebaran</h2>
    <div class="chart-card">
        <div class="chart-card__head">
            <h3>Jumlah Customer: 8 Segmen RFM × 4 Cluster K-Means</h3>
            <?= render_data_source(
                'Crosstab RFM x K-Means',
                'customer_rfm JOIN rfm_segment_ref JOIN kmeans_clusters JOIN kmeans_cluster_ref',
                'customer_rfm.RFM_Segment_ID = rfm_segment_ref.RFM_Segment_ID; customer_rfm.Customer_ID = kmeans_clusters.Customer_ID; kmeans_clusters.KMeans_Cluster = kmeans_cluster_ref.KMeans_Cluster',
                'COUNT(*) GROUP BY RFM_Segment_ID, KMeans_Cluster',
                '5.878 customer'
            ) ?>
        </div>
        <div id="chart-heatmap" class="chart-canvas chart-canvas--tall"></div>
        <p class="chart-hint">Arahkan kursor ke tiap sel untuk melihat detail segmen, cluster, jumlah, dan persentase.</p>
    </div>

    <?php if (!empty($kombinasi_terbesar)): ?>
    <div class="callout" style="margin-top:16px;">
        <strong>Kombinasi terbesar:</strong>
        <p>
            <?= aman($kombinasi_terbesar['kode_pola']) ?> — <?= aman($kombinasi_terbesar['rfm_segment_name']) ?>
            bersama Cluster <?= $kombinasi_terbesar['KMeans_Cluster'] ?> ( <?= aman($kombinasi_terbesar['kmeans_segment_name']) ?> )
            mencakup <?= aman(format_angka($kombinasi_terbesar['jumlah_customer'])) ?> customer —
            kombinasi terbanyak di antara seluruh 32 kemungkinan pasangan segmen-cluster.
        </p>
    </div>
    <?php endif; ?>
</section>

<!-- DISTRIBUSI -->
<section class="page-section" id="distribusi">
    <h2 class="section-title">Distribusi Berdampingan</h2>
    <div class="chart-grid">
        <div class="chart-card">
            <div class="chart-card__head"><h3>8 Segmen RFM Rule-Based</h3></div>
            <div id="chart-distribusi-rfm-small" class="chart-canvas"></div>
        </div>
        <div class="chart-card">
            <div class="chart-card__head"><h3>4 Cluster K-Means</h3></div>
            <div id="chart-distribusi-kmeans-small" class="chart-canvas"></div>
        </div>
    </div>
</section>

<!-- ANALISIS PERBEDAAN -->
<section class="page-section" id="analisis-perbedaan">
    <h2 class="section-title">Analisis Perbedaan</h2>

    <div class="kpi-grid">
        <div class="kpi-card">
            <span class="kpi-card__label">Chi-Square</span>
            <span class="kpi-card__value"><?= aman(format_angka($konstanta['comparison']['chi_square'], 2)) ?></span>
        </div>
        <div class="kpi-card">
            <span class="kpi-card__label">Degrees of Freedom</span>
            <span class="kpi-card__value"><?= $konstanta['comparison']['dof'] ?></span>
        </div>
        <div class="kpi-card">
            <span class="kpi-card__label">Cramer's V</span>
            <span class="kpi-card__value"><?= aman(format_angka($konstanta['comparison']['cramers_v'], 4)) ?></span>
        </div>
        <div class="kpi-card">
            <span class="kpi-card__label">Adjusted Rand Index</span>
            <span class="kpi-card__value"><?= aman(format_angka($konstanta['comparison']['ari'], 4)) ?></span>
        </div>
    </div>

    <div class="callout" style="margin-top:16px;">
        <p>
            <strong>Cramer's V</strong> mengukur kekuatan asosiasi antara dua variabel kategorikal
            (Segmen RFM dan Cluster K-Means) — nilai 0 berarti tidak ada asosiasi, 1 berarti asosiasi
            sempurna. Nilai <?= aman(format_angka($konstanta['comparison']['cramers_v'], 4)) ?> tergolong
            asosiasi yang cukup kuat.
        </p>
        <p>
            <strong>Adjusted Rand Index (ARI)</strong> mengukur kemiripan dua hasil pengelompokan
            (partisi) secara berpasangan, disesuaikan terhadap kemungkinan kesamaan yang terjadi
            karena kebetulan. Nilai <?= aman(format_angka($konstanta['comparison']['ari'], 4)) ?> menunjukkan
            kesamaan pengelompokan pada level pasangan customer yang moderat — lebih rendah dari
            Cramer's V karena ARI menghitung kecocokan yang jauh lebih ketat (pasangan demi pasangan),
            sementara Cramer's V mengukur asosiasi keseluruhan tabel.
        </p>
        <p>
            Kedua ukuran ini <strong>tidak saling bertentangan</strong>: keduanya menunjukkan bahwa
            RFM Rule-Based dan K-Means memiliki keterkaitan yang nyata, tetapi tidak menghasilkan
            pengelompokan customer yang identik. Tidak ada dari kedua metode ini yang dinyatakan
            "lebih benar" atau "menang" dibanding yang lain — keduanya mengukur aspek berbeda dari
            data yang sama, dan dapat saling melengkapi sebagai informasi pendukung.
        </p>
    </div>
</section>

<script>
    window.__comparisonData = <?= json_encode($crosstab, JSON_UNESCAPED_UNICODE) ?>;
</script>
