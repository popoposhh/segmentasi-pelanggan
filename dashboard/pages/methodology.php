<?php
/**
 * pages/methodology.php
 * ------------------------------------------------------------------
 * Dokumentasi metodologi penelitian (dataset, preprocessing, RFM,
 * K-Means, Naive Bayes, comparison, sensitivity) dan metodologi
 * pengembangan sistem (Agile). Memakai elemen <details>/<summary>
 * bawaan HTML sebagai accordion, tanpa JavaScript tambahan.
 * ------------------------------------------------------------------
 */

$konstanta = require __DIR__ . '/../config/research_constants.php';

$js_halaman = null;
?>

<div class="topbar">
    <div>
        <p class="topbar__eyebrow">Dokumentasi</p>
        <h1 class="topbar__title">Metodologi</h1>
    </div>
    <p class="topbar__desc">Ringkasan metodologi penelitian (analisis data) dan metodologi pengembangan dashboard.</p>
</div>

<section class="page-section">
    <h2 class="section-title">Metodologi Penelitian</h2>

    <details class="accordion-item" open>
        <summary>1. Dataset</summary>
        <div class="accordion-body">
            <p>
                Penelitian menggunakan dataset <strong><?= aman($konstanta['dataset']['nama_dataset']) ?></strong>,
                berisi <?= aman(format_angka($konstanta['dataset']['total_baris_mentah'])) ?> baris transaksi mentah
                dari <?= aman($konstanta['dataset']['jumlah_sheet_sumber']) ?> sheet sumber data, mencakup periode
                <?= aman($konstanta['dataset']['rentang_tanggal_mulai']) ?> sampai <?= aman($konstanta['dataset']['rentang_tanggal_selesai']) ?>.
            </p>
        </div>
    </details>

    <details class="accordion-item">
        <summary>2. Data Preprocessing</summary>
        <div class="accordion-body">
            <div class="table-scroll">
                <table class="data-table">
                    <thead><tr><th>Kondisi Data</th><th>Perlakuan</th><th>Alasan</th></tr></thead>
                    <tbody>
                        <?php foreach ($konstanta['preprocessing_steps'] as $step): ?>
                        <tr>
                            <td><?= aman($step['nama']) ?></td>
                            <td><?= aman($step['aksi']) ?></td>
                            <td><?= aman($step['alasan']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <p class="section-note">
                Hasil akhir preprocessing: <?= aman(format_angka($konstanta['dataset']['total_baris_valid'])) ?> transaksi valid
                dari <?= aman(format_angka($konstanta['dataset']['total_invoice_unik'])) ?> invoice unik.
            </p>
        </div>
    </details>

    <details class="accordion-item">
        <summary>3. RFM</summary>
        <div class="accordion-body">
            <p>
                RFM dihitung pada level customer dari transaksi valid: Recency (jarak hari sejak
                transaksi terakhir), Frequency (jumlah invoice unik), dan Monetary (total
                Quantity × Price, tidak termasuk kode non-produk). Detail lengkap ada di halaman
                <a href="index.php?page=rfm">Analisis RFM</a>.
            </p>
        </div>
    </details>

    <details class="accordion-item">
        <summary>4. Rule-Based Segmentation</summary>
        <div class="accordion-body">
            <p>
                Tiap dimensi RFM diberi skor kuantil lalu disederhanakan menjadi kategori Atas/Bawah,
                menghasilkan 8 kombinasi pola (segmen). Aturan kategori dan distribusi lengkap
                tersedia di halaman <a href="index.php?page=rfm#rfm-scoring">RFM Scoring</a>.
            </p>
        </div>
    </details>

    <details class="accordion-item">
        <summary>5. K-Means</summary>
        <div class="accordion-body">
            <p>
                Fitur RFM ditransformasi (log1p pada Frequency dan Monetary) dan distandardisasi
                (StandardScaler), lalu dievaluasi untuk K=2 sampai K=10 menggunakan Silhouette Score,
                Elbow Method, dan kestabilan (Adjusted Rand Index antar percobaan). Detail evaluasi
                dan alasan pemilihan K=4 ada di halaman <a href="index.php?page=kmeans">Analisis K-Means</a>.
            </p>
        </div>
    </details>

    <details class="accordion-item">
        <summary>6. Naive Bayes</summary>
        <div class="accordion-body">
            <p>
                Gaussian Naive Bayes dilatih menggunakan fitur RFM skala asli untuk memprediksi
                label <code>KMeans_Cluster</code>. Model ini adalah classifier tambahan, bukan
                metode segmentasi baru, dan tidak menjadi bukti independen bahwa K-Means benar.
                Detail evaluasi ada di halaman <a href="index.php?page=naive_bayes">Naive Bayes</a>.
            </p>
        </div>
    </details>

    <details class="accordion-item">
        <summary>7. Comparison</summary>
        <div class="accordion-body">
            <p>
                RFM Rule-Based dan K-Means dibandingkan menggunakan Cramer's V (kekuatan asosiasi)
                dan Adjusted Rand Index (kesamaan pengelompokan berpasangan). Tidak ada klaim salah
                satu metode "lebih benar". Detail ada di halaman <a href="index.php?page=comparison">Comparison</a>.
            </p>
        </div>
    </details>

    <details class="accordion-item">
        <summary>8. Sensitivity Analysis</summary>
        <div class="accordion-body">
            <div class="table-scroll">
                <table class="data-table">
                    <thead><tr><th>Pengujian</th><th>Jumlah Customer Diuji</th><th>ARI vs Model Utama</th><th>Keterangan</th></tr></thead>
                    <tbody>
                        <tr>
                            <td>Customer dengan Monetary = 0</td>
                            <td><?= aman(format_angka($konstanta['sensitivity']['monetary_nol']['jumlah_customer'])) ?></td>
                            <td><?= aman(format_angka($konstanta['sensitivity']['monetary_nol']['ari_vs_utama'], 4)) ?></td>
                            <td><?= aman($konstanta['sensitivity']['monetary_nol']['keterangan']) ?></td>
                        </tr>
                        <tr>
                            <td>Outlier ekstrem</td>
                            <td><?= aman(format_angka($konstanta['sensitivity']['outlier']['jumlah_customer'])) ?></td>
                            <td><?= aman(format_angka($konstanta['sensitivity']['outlier']['ari_vs_utama'], 4)) ?></td>
                            <td><?= aman($konstanta['sensitivity']['outlier']['keterangan']) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </details>
</section>

<section class="page-section">
    <h2 class="section-title">Metodologi Pengembangan Sistem</h2>
    <p class="section-desc">
        Dashboard ini dikembangkan secara iteratif menggunakan pendekatan Agile. Pengembangan
        dilakukan melalui beberapa siklus yang mencakup perencanaan kebutuhan, implementasi fitur,
        pengujian, evaluasi, dan perbaikan — bukan sebagai satu proses linear sekali jalan.
    </p>

    <div class="agile-flow">
        <div class="agile-flow__step">
            <span class="agile-flow__icon">📋</span>
            <h4>Planning</h4>
            <p>Menentukan kebutuhan halaman, struktur data, dan teknologi (PHP native, MySQL, ApexCharts) berdasarkan hasil analisis yang sudah tersedia.</p>
        </div>
        <div class="agile-flow__step">
            <span class="agile-flow__icon">🎨</span>
            <h4>Design</h4>
            <p>Merancang struktur folder modular, skema database, dan tampilan (sidebar navy, kartu putih, palet warna fungsional).</p>
        </div>
        <div class="agile-flow__step">
            <span class="agile-flow__icon">💻</span>
            <h4>Development</h4>
            <p>Implementasi bertahap per fitur/halaman (Overview, RFM, K-Means, Naive Bayes, Comparison, Customer Explorer), setiap fitur diuji begitu selesai dibangun.</p>
        </div>
        <div class="agile-flow__step">
            <span class="agile-flow__icon">🧪</span>
            <h4>Testing</h4>
            <p>Pengujian query, endpoint API, dan tampilan pada tiap iterasi sebelum lanjut ke fitur berikutnya.</p>
        </div>
        <div class="agile-flow__step">
            <span class="agile-flow__icon">🔁</span>
            <h4>Evaluation / Review</h4>
            <p>Peninjauan hasil tiap iterasi (termasuk umpan balik langsung), lalu perbaikan diterapkan pada iterasi berikutnya.</p>
        </div>
    </div>

    <p class="section-note">
        Pendekatan ini digunakan murni untuk proses <strong>pengembangan perangkat lunak dashboard</strong>,
        terpisah dari metodologi analisis data (RFM, K-Means, Naive Bayes) yang dijelaskan pada bagian
        sebelumnya. Dokumentasi lebih rinci tersedia di <code>dokumentasi/metodologi_agile.md</code>.
    </p>
</section>
