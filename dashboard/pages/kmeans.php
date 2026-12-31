<?php
/**
 * pages/kmeans.php
 * ------------------------------------------------------------------
 * Halaman analisis K-Means: penjelasan metode, transformasi fitur,
 * evaluasi K=2-10, alasan pemilihan K=4, distribusi & profil cluster,
 * dan daftar customer interaktif per cluster.
 * ------------------------------------------------------------------
 */

require_once __DIR__ . '/../queries/kmeans_queries.php';

$pdo = get_db_connection();

$distribusi_cluster = get_distribusi_cluster_kmeans($pdo);
$profil_cluster      = get_profil_cluster_kmeans($pdo);
$konstanta           = require __DIR__ . '/../config/research_constants.php';

// --- Detail Customer (dirender server-side, tanpa JS) ---
// Dipilih lewat URL: index.php?page=kmeans&cluster=0..3
$cluster_dipilih = null;
if (isset($_GET['cluster']) && ctype_digit((string) $_GET['cluster']) && (int) $_GET['cluster'] <= 3) {
    $cluster_dipilih = (int) $_GET['cluster'];
}
$detail_customer      = $cluster_dipilih !== null ? get_customer_by_cluster($pdo, $cluster_dipilih, 50) : [];
$nama_cluster_dipilih = '';
foreach ($distribusi_cluster as $dc) {
    if ($cluster_dipilih !== null && (int) $dc['KMeans_Cluster'] === $cluster_dipilih) {
        $nama_cluster_dipilih = $dc['Segment_Name'];
    }
}

$js_halaman = 'kmeans.js';
?>

<div class="topbar">
    <div>
        <p class="topbar__eyebrow">Clustering</p>
        <h1 class="topbar__title">Analisis K-Means</h1>
    </div>
    <p class="topbar__desc">
        Segmentasi pelanggan berbasis kedekatan pola pada ruang tiga dimensi RFM,
        tanpa ambang batas tetap seperti pada pendekatan Rule-Based.
    </p>
</div>

<!-- TENTANG K-MEANS -->
<section class="page-section" id="tentang-kmeans">
    <h2 class="section-title">Tentang K-Means</h2>
    <p class="section-desc">
        K-Means adalah algoritma pengelompokan (clustering) yang membagi data menjadi
        K kelompok berdasarkan kedekatan jarak antar titik data. Setiap kelompok memiliki
        titik pusat (centroid); setiap customer dimasukkan ke kelompok dengan centroid terdekat,
        lalu posisi centroid diperbarui berulang kali hingga stabil.
    </p>
    <p class="section-desc">
        Berbeda dari RFM Rule-Based yang membagi tiap dimensi secara terpisah dengan ambang
        tetap, K-Means melihat ketiga dimensi (Recency, Frequency, Monetary) secara bersamaan,
        sehingga dapat menangkap pola yang tidak selalu sejalan dengan batas kategori tetap.
    </p>
</section>

<!-- PENGOLAHAN DATA -->
<section class="page-section" id="pengolahan-data">
    <h2 class="section-title">Pengolahan Data</h2>
    <ol class="flow-inline">
        <li>RFM per customer</li>
        <li>Transformasi log1p (F, M)</li>
        <li>StandardScaler</li>
        <li>Uji K=2–10</li>
        <li>Pilih K=4</li>
        <li>Profil cluster</li>
    </ol>
</section>

<!-- TRANSFORMASI & SCALING -->
<section class="page-section" id="transformasi-scaling">
    <h2 class="section-title">Transformasi & Scaling</h2>
    <p class="section-desc">
        K-Means berbasis jarak Euclidean, sehingga sensitif terhadap skala dan bentuk sebaran data.
        Frequency dan Monetary memiliki skewness (kemencengan distribusi) yang sangat tinggi,
        sehingga ditransformasi lebih dulu sebelum di-scaling.
    </p>

    <div class="table-scroll">
        <table class="data-table">
            <thead><tr><th>Dimensi</th><th>Skewness Sebelum</th><th>Skewness Sesudah log1p</th></tr></thead>
            <tbody>
                <tr>
                    <td>Recency</td>
                    <td><?= aman(format_angka($konstanta['transformasi']['skewness_sebelum']['recency'], 3)) ?></td>
                    <td>— (tidak ditransformasi)</td>
                </tr>
                <tr>
                    <td>Frequency</td>
                    <td><?= aman(format_angka($konstanta['transformasi']['skewness_sebelum']['frequency'], 3)) ?></td>
                    <td><?= aman(format_angka($konstanta['transformasi']['skewness_sesudah_log1p']['frequency'], 3)) ?></td>
                </tr>
                <tr>
                    <td>Monetary</td>
                    <td><?= aman(format_angka($konstanta['transformasi']['skewness_sebelum']['monetary'], 3)) ?></td>
                    <td><?= aman(format_angka($konstanta['transformasi']['skewness_sesudah_log1p']['monetary'], 3)) ?></td>
                </tr>
            </tbody>
        </table>
    </div>
    <p class="section-note">
        Recency tidak ditransformasi karena skewness-nya relatif ringan. Setelah transformasi,
        ketiga fitur (Recency, Frequency_log, Monetary_log) distandardisasi dengan StandardScaler
        (rata-rata 0, standar deviasi 1) supaya tidak ada dimensi yang mendominasi hanya karena
        skala angkanya lebih besar.
    </p>
</section>

<!-- EVALUASI K -->
<section class="page-section" id="evaluasi-k">
    <h2 class="section-title">Evaluasi K=2 sampai K=10</h2>
    <p class="section-desc">
        Jumlah cluster (K) dievaluasi memakai tiga sudut pandang: Elbow Method (Inertia),
        Silhouette Score, dan kestabilan hasil (Adjusted Rand Index/ARI) antar percobaan dengan
        titik awal berbeda.
    </p>

    <div class="chart-grid">
        <div class="chart-card">
            <div class="chart-card__head"><h3>Elbow Method (Inertia)</h3></div>
            <div id="chart-elbow" class="chart-canvas"></div>
        </div>
        <div class="chart-card">
            <div class="chart-card__head"><h3>Silhouette Score</h3></div>
            <div id="chart-silhouette" class="chart-canvas"></div>
        </div>
    </div>

    <div class="table-scroll" style="margin-top:16px;">
        <table class="data-table">
            <thead><tr><th>K</th><th>Inertia</th><th>Silhouette Score</th><th>Stability ARI (mean)</th></tr></thead>
            <tbody>
                <?php foreach ($konstanta['kmeans_evaluasi'] as $k => $row): ?>
                <tr class="<?= $k === $konstanta['kmeans_k_terpilih'] ? 'is-highlighted' : '' ?>">
                    <td>K = <?= $k ?><?= $k === $konstanta['kmeans_k_terpilih'] ? ' <span class="badge badge--primary">dipilih</span>' : '' ?></td>
                    <td><?= aman(format_angka($row['inertia'], 2)) ?></td>
                    <td><?= aman(format_angka($row['silhouette'], 4)) ?></td>
                    <td><?= $row['ari_stability'] !== null ? aman(format_angka($row['ari_stability'], 4)) : '—' ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- PEMILIHAN K=4 -->
<section class="page-section" id="pemilihan-k">
    <h2 class="section-title">Pemilihan K=4</h2>
    <div class="callout">
        <p><?= aman($konstanta['kmeans_alasan_pemilihan_k']) ?></p>
    </div>
    <p class="section-note">
        Silhouette Score tertinggi diperoleh pada K=2 (<?= aman(format_angka($konstanta['kmeans_evaluasi'][2]['silhouette'], 4)) ?>),
        namun K=2 dinilai terlalu sederhana untuk kebutuhan interpretasi segmentasi bisnis.
        K=4 dipilih dengan mempertimbangkan keseimbangan antara kestabilan clustering
        (ARI rata-rata <?= aman(format_angka($konstanta['kmeans_evaluasi'][4]['ari_stability'], 4)) ?>),
        ukuran tiap cluster yang tidak terlalu kecil, dan karakteristik RFM yang cukup berbeda
        antar cluster untuk diinterpretasikan.
    </p>
</section>

<!-- DISTRIBUSI 4 CLUSTER -->
<section class="page-section" id="distribusi-cluster">
    <h2 class="section-title">Distribusi 4 Cluster</h2>
    <div class="chart-card">
        <div class="chart-card__head">
            <h3>Jumlah Customer per Cluster</h3>
            <?= render_data_source(
                'Distribusi Cluster K-Means',
                'kmeans_clusters',
                'kmeans_clusters.KMeans_Cluster = kmeans_cluster_ref.KMeans_Cluster',
                'COUNT(Customer_ID) GROUP BY KMeans_Cluster',
                '5.878 customer'
            ) ?>
        </div>
        <div id="chart-kmeans-distribusi" class="chart-canvas"></div>
        <p class="chart-hint">Klik salah satu batang untuk melihat daftar customer pada cluster tersebut di bagian Detail Customer.</p>
    </div>
</section>

<!-- PROFIL CLUSTER -->
<section class="page-section" id="profil-cluster">
    <h2 class="section-title">Profil Cluster</h2>
    <p class="section-desc">
        <?= render_data_source(
            'Profil Cluster K-Means',
            'kmeans_clusters JOIN customer_rfm',
            'kmeans_clusters.Customer_ID = customer_rfm.Customer_ID',
            'AVG(Recency), AVG(Frequency), AVG(Monetary) GROUP BY KMeans_Cluster',
            '5.878 customer'
        ) ?>
    </p>
    <div class="table-scroll">
        <table class="data-table">
            <thead><tr><th>Cluster</th><th>Segmen</th><th>Jumlah</th><th>%</th><th>Rata Recency</th><th>Rata Frequency</th><th>Rata Monetary</th></tr></thead>
            <tbody>
                <?php foreach ($profil_cluster as $c): ?>
                <tr>
                    <td>Cluster <?= $c['KMeans_Cluster'] ?></td>
                    <td><?= aman($c['Segment_Name']) ?></td>
                    <td><?= aman(format_angka($c['jumlah_customer'])) ?></td>
                    <td><?= aman(format_angka($c['persentase'], 2)) ?>%</td>
                    <td><?= aman(format_angka((float) $c['rata_recency'], 2)) ?> hari</td>
                    <td><?= aman(format_angka((float) $c['rata_frequency'], 2)) ?></td>
                    <td><?= aman(format_angka((float) $c['rata_monetary'], 2)) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="section-note">
        Rata-rata Monetary pada Cluster 0 (nilai tertinggi) turut dipengaruhi oleh beberapa
        customer dengan nilai transaksi ekstrem, sehingga angka rata-rata tersebut tidak
        seragam mencerminkan seluruh anggota cluster.
    </p>
</section>

<!-- DETAIL CUSTOMER -->
<section class="page-section" id="detail-customer">
    <h2 class="section-title">Detail Customer</h2>
    <p class="section-desc" id="kmeans-detail-hint">
        <?php if ($cluster_dipilih === null): ?>
            Pilih salah satu cluster di bawah ini (atau klik batang pada grafik distribusi) untuk menampilkan daftar customer-nya di sini.
        <?php elseif (empty($detail_customer)): ?>
            Tidak ada customer pada Cluster <?= $cluster_dipilih ?>.
        <?php else: ?>
            Menampilkan <?= count($detail_customer) ?> customer pertama pada Cluster <?= $cluster_dipilih ?> — <?= aman($nama_cluster_dipilih) ?> (diurutkan dari Monetary tertinggi).
        <?php endif; ?>
    </p>
    <div class="detail-buttons">
        <?php foreach ($distribusi_cluster as $dc): ?>
        <a class="btn <?= $cluster_dipilih === (int) $dc['KMeans_Cluster'] ? 'btn--primary' : 'btn--ghost' ?>"
           href="index.php?page=kmeans&amp;cluster=<?= (int) $dc['KMeans_Cluster'] ?>#detail-customer"
           title="<?= aman($dc['Segment_Name']) ?>">Cluster <?= (int) $dc['KMeans_Cluster'] ?></a>
        <?php endforeach; ?>
    </div>
    <div class="table-scroll">
        <table class="data-table" id="kmeans-detail-table">
            <thead><tr><th>Customer ID</th><th>Country</th><th>Recency</th><th>Frequency</th><th>Monetary</th><th>RFM Code</th></tr></thead>
            <tbody>
                <?php foreach ($detail_customer as $r): ?>
                <tr>
                    <td><?= (int) $r['Customer_ID'] ?></td>
                    <td><?= aman($r['Country']) ?></td>
                    <td><?= aman(format_angka((float) $r['Recency'])) ?> hari</td>
                    <td><?= aman(format_angka((float) $r['Frequency'])) ?></td>
                    <td><?= aman(format_angka((float) $r['Monetary'], 2)) ?></td>
                    <td><code><?= aman($r['RFM_Code']) ?></code></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<script>
    window.__kmeansData = {
        distribusi: <?= json_encode($distribusi_cluster, JSON_UNESCAPED_UNICODE) ?>,
        evaluasi: <?= json_encode($konstanta['kmeans_evaluasi'], JSON_UNESCAPED_UNICODE) ?>,
        kTerpilih: <?= $konstanta['kmeans_k_terpilih'] ?>
    };
</script>
