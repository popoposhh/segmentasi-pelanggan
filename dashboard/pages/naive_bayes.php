<?php
/**
 * pages/naive_bayes.php
 * ------------------------------------------------------------------
 * Halaman evaluasi model Gaussian Naive Bayes. Hasil diambil dari
 * config/research_constants.php (metrik model, bukan data customer-
 * level, sehingga tidak tersimpan di database).
 * ------------------------------------------------------------------
 */

$konstanta = require __DIR__ . '/../config/research_constants.php';
$nb = $konstanta['naive_bayes'];

$js_halaman = null;

$nama_cluster = [
    0 => 'Cluster 0',
    1 => 'Cluster 1',
    2 => 'Cluster 2',
    3 => 'Cluster 3',
];
?>

<div class="topbar">
    <div>
        <p class="topbar__eyebrow">Klasifikasi</p>
        <h1 class="topbar__title">Naive Bayes</h1>
    </div>
    <p class="topbar__desc">
        Model klasifikasi tambahan untuk mempelajari apakah karakteristik RFM dapat
        memprediksi label cluster K-Means.
    </p>
</div>

<!-- TENTANG NAIVE BAYES -->
<section class="page-section" id="tentang-naive-bayes">
    <h2 class="section-title">Tentang Naive Bayes</h2>
    <p class="section-desc">
        <?= aman($nb['model']) ?> adalah algoritma klasifikasi berbasis probabilitas yang
        mengasumsikan setiap fitur saling independen terhadap fitur lainnya, dan untuk setiap
        kelas, nilai fitur numerik mengikuti distribusi normal.
    </p>

    <div class="callout callout--warning">
        <strong>Penting — batasan penggunaan:</strong>
        <p>
            Naive Bayes pada halaman ini <strong>bukan metode segmentasi baru</strong> dan
            <strong>bukan pembanding independen</strong> yang membuktikan K-Means benar atau salah.
            Model ini murni classifier yang belajar memetakan karakteristik RFM (Recency,
            Frequency, Monetary) ke label cluster K-Means yang sudah ada. Performa klasifikasi
            yang tinggi hanya menunjukkan bahwa cluster K-Means memiliki batas yang relatif
            konsisten terhadap fitur RFM — bukan bukti bahwa jumlah atau bentuk cluster tersebut
            "paling benar".
        </p>
    </div>
</section>

<!-- INPUT & TARGET -->
<section class="page-section" id="input-target">
    <h2 class="section-title">Input &amp; Target</h2>
    <div class="kv-grid">
        <div class="kv-card">
            <span class="kv-card__label">Fitur (X)</span>
            <span class="kv-card__value"><?= aman(implode(', ', $nb['fitur'])) ?></span>
        </div>
        <div class="kv-card">
            <span class="kv-card__label">Target (y)</span>
            <span class="kv-card__value"><?= aman($nb['target']) ?></span>
        </div>
        <div class="kv-card">
            <span class="kv-card__label">Data Latih (Train)</span>
            <span class="kv-card__value"><?= aman(format_angka($nb['n_train'])) ?> customer</span>
        </div>
        <div class="kv-card">
            <span class="kv-card__label">Data Uji (Test)</span>
            <span class="kv-card__value"><?= aman(format_angka($nb['n_test'])) ?> customer</span>
        </div>
    </div>
    <p class="section-note">
        Pembagian data latih dan uji dilakukan 80:20 dengan <code>random_state=<?= $nb['random_state'] ?></code>
        (agar hasil dapat direproduksi) dan <code>stratify</code> pada label cluster, supaya proporsi
        keempat cluster pada data latih dan data uji tetap seimbang mengingat ukuran cluster yang
        tidak sama besar.
    </p>
</section>

<!-- HASIL PREDIKSI -->
<section class="page-section" id="hasil-prediksi">
    <h2 class="section-title">Hasil Prediksi — Confusion Matrix</h2>
    <p class="section-desc">
        Baris menunjukkan label cluster sebenarnya (aktual), kolom menunjukkan label yang
        diprediksi model.
    </p>

    <div class="table-scroll">
        <table class="data-table confusion-matrix">
            <thead>
                <tr>
                    <th>Aktual \ Prediksi</th>
                    <?php foreach ($nama_cluster as $c): ?><th><?= $c ?></th><?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($nb['confusion_matrix'] as $i => $baris): ?>
                <tr>
                    <th><?= $nama_cluster[$i] ?></th>
                    <?php foreach ($baris as $j => $nilai): ?>
                        <td class="<?= $i === $j ? 'confusion-matrix__correct' : ($nilai > 0 ? 'confusion-matrix__wrong' : '') ?>">
                            <?= aman(format_angka($nilai)) ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="section-note">Sel diagonal (hijau) adalah prediksi yang benar; sel di luar diagonal adalah kesalahan klasifikasi.</p>
</section>

<!-- EVALUASI MODEL -->
<section class="page-section" id="evaluasi-model">
    <h2 class="section-title">Evaluasi Model</h2>

    <div class="kpi-grid">
        <div class="kpi-card">
            <span class="kpi-card__label">Accuracy</span>
            <span class="kpi-card__value"><?= aman(format_angka($nb['accuracy'] * 100, 2)) ?>%</span>
        </div>
        <div class="kpi-card">
            <span class="kpi-card__label">Precision (macro)</span>
            <span class="kpi-card__value"><?= aman(format_angka($nb['precision_macro'] * 100, 2)) ?>%</span>
        </div>
        <div class="kpi-card">
            <span class="kpi-card__label">Recall (macro)</span>
            <span class="kpi-card__value"><?= aman(format_angka($nb['recall_macro'] * 100, 2)) ?>%</span>
        </div>
        <div class="kpi-card">
            <span class="kpi-card__label">F1-Score (macro)</span>
            <span class="kpi-card__value"><?= aman(format_angka($nb['f1_macro'] * 100, 2)) ?>%</span>
        </div>
    </div>

    <h3 class="subsection-title">Rincian per Cluster</h3>
    <div class="table-scroll">
        <table class="data-table">
            <thead><tr><th>Cluster</th><th>Precision</th><th>Recall</th><th>F1-Score</th><th>Support</th></tr></thead>
            <tbody>
                <?php foreach ($nb['per_kelas'] as $cluster_id => $m): ?>
                <tr>
                    <td><?= $nama_cluster[$cluster_id] ?></td>
                    <td><?= aman(format_angka($m['precision'] * 100, 2)) ?>%</td>
                    <td><?= aman(format_angka($m['recall'] * 100, 2)) ?>%</td>
                    <td><?= aman(format_angka($m['f1'] * 100, 2)) ?>%</td>
                    <td><?= aman(format_angka($m['support'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- INTERPRETASI -->
<section class="page-section" id="interpretasi">
    <h2 class="section-title">Interpretasi</h2>
    <p class="section-desc">
        Model mencapai akurasi <?= aman(format_angka($nb['accuracy'] * 100, 2)) ?>% pada data uji,
        artinya karakteristik RFM (dalam skala asli, tanpa transformasi log1p/StandardScaler)
        cukup konsisten untuk memprediksi label cluster K-Means pada sebagian besar customer.
    </p>
    <p class="section-desc">
        Recall Cluster 0 (<?= aman(format_angka($nb['per_kelas'][0]['recall'] * 100, 2)) ?>%) relatif
        lebih rendah dibanding cluster lain — dari confusion matrix terlihat 48 customer Cluster 0
        justru diprediksi sebagai Cluster 1. Ini dapat terjadi karena Cluster 0 dan Cluster 1
        sama-sama memiliki Recency yang relatif rendah, sehingga model berbasis distribusi normal
        pada fitur skala asli lebih sulit memisahkan keduanya dibanding Frequency dan Monetary
        yang lebih kontras.
    </p>
    <div class="callout">
        <p>
            Hasil ini tidak menyatakan bahwa K-Means "terbukti benar", dan tidak menggantikan
            evaluasi clustering (Silhouette Score, stability ARI) yang sudah dibahas pada halaman
            K-Means. Naive Bayes di sini berperan sebagai alat bantu tambahan untuk melihat
            konsistensi hubungan antara fitur RFM dan label cluster yang terbentuk.
        </p>
    </div>
</section>
