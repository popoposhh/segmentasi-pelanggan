<?php
/**
 * pages/rfm.php
 * ------------------------------------------------------------------
 * Halaman analisis RFM Rule-Based. Menjelaskan metode, menampilkan
 * scoring, distribusi 8 segmen, profil tiap segmen, dan daftar
 * customer interaktif per segmen.
 * ------------------------------------------------------------------
 */

require_once __DIR__ . '/../queries/rfm_queries.php';

$pdo = get_db_connection();

$distribusi_segmen = get_distribusi_segmen_rfm($pdo);
$profil_segmen      = get_profil_segmen_rfm($pdo);

// --- Detail Customer (dirender server-side, tanpa JS) ---
// Dipilih lewat URL: index.php?page=rfm&segmen=1..8
$segmen_dipilih = null;
if (isset($_GET['segmen']) && ctype_digit((string) $_GET['segmen']) && (int) $_GET['segmen'] >= 1 && (int) $_GET['segmen'] <= 8) {
    $segmen_dipilih = (int) $_GET['segmen'];
}
$detail_customer     = $segmen_dipilih !== null ? get_customer_by_segmen($pdo, $segmen_dipilih, 50) : [];
$nama_segmen_dipilih = '';
$kode_segmen_dipilih = '';
foreach ($distribusi_segmen as $sg) {
    if ($segmen_dipilih !== null && (int) $sg['RFM_Segment_ID'] === $segmen_dipilih) {
        $nama_segmen_dipilih = $sg['Segment_Name'];
        $kode_segmen_dipilih = $sg['kode_pola'];
    }
}

$js_halaman = 'rfm.js';
?>

<div class="topbar">
    <div>
        <p class="topbar__eyebrow">RFM Rule-Based</p>
        <h1 class="topbar__title">Analisis RFM</h1>
    </div>
    <p class="topbar__desc">
        Segmentasi pelanggan berbasis aturan ambang batas (threshold) pada tiga dimensi:
        Recency, Frequency, dan Monetary.
    </p>
</div>

<!-- ============================================================ -->
<!-- TENTANG RFM -->
<!-- ============================================================ -->
<section class="page-section" id="tentang-rfm">
    <h2 class="section-title">Tentang RFM</h2>
    <p class="section-desc">
        RFM adalah cara mengukur perilaku transaksi pelanggan lewat tiga angka sederhana.
    </p>

    <div class="dim-grid">
        <div class="dim-card" style="--dim-color: var(--dim-recency); --dim-color-soft: var(--dim-recency-soft);">
            <span class="dim-card__label">R</span>
            <h3>Recency</h3>
            <p>Jarak waktu (hari) sejak transaksi terakhir customer, dihitung terhadap tanggal referensi. Semakin kecil nilainya, semakin baru customer tersebut bertransaksi.</p>
        </div>
        <div class="dim-card" style="--dim-color: var(--dim-frequency); --dim-color-soft: var(--dim-frequency-soft);">
            <span class="dim-card__label">F</span>
            <h3>Frequency</h3>
            <p>Jumlah invoice unik yang pernah dibuat customer. Satu invoice bisa berisi banyak produk, tetap dihitung satu transaksi.</p>
        </div>
        <div class="dim-card" style="--dim-color: var(--dim-monetary); --dim-color-soft: var(--dim-monetary-soft);">
            <span class="dim-card__label">M</span>
            <h3>Monetary</h3>
            <p>Total nilai pembelian (Quantity × Price) yang dikumpulkan dari seluruh transaksi produk customer, tidak termasuk kode non-produk (ongkos kirim, dsb).</p>
        </div>
    </div>

    <p class="section-note">
        Ketiga dimensi dipakai bersama karena masing-masing menangkap aspek perilaku yang berbeda:
        Recency menunjukkan keterkinian, Frequency menunjukkan keteraturan, dan Monetary menunjukkan
        besaran nilai transaksi. Customer dengan kombinasi ketiganya yang berbeda dapat menunjukkan
        pola perilaku yang berbeda pula.
    </p>
</section>

<!-- ============================================================ -->
<!-- PENGOLAHAN DATA -->
<!-- ============================================================ -->
<section class="page-section" id="pengolahan-data">
    <h2 class="section-title">Pengolahan Data</h2>
    <p class="section-desc">Alur data transaksi menjadi RFM pada level customer.</p>

    <ol class="flow-inline">
        <li>Data transaksi valid</li>
        <li>Kelompokkan per Customer_ID</li>
        <li>Hitung Recency, Frequency, Monetary</li>
        <li>Scoring (kuantil)</li>
        <li>Kategori Atas/Bawah</li>
        <li>Segmentasi Rule-Based</li>
    </ol>
</section>

<!-- ============================================================ -->
<!-- RFM SCORING -->
<!-- ============================================================ -->
<section class="page-section" id="rfm-scoring">
    <h2 class="section-title">RFM Scoring</h2>
    <p class="section-desc">
        Setiap dimensi dibagi ke beberapa level menggunakan kuantil, lalu disederhanakan
        menjadi dua kategori: Atas dan Bawah.
        <?= render_data_source(
            'Kategori R/F/M per Customer',
            'customer_rfm',
            '',
            'Kolom R_Category, F_Category, M_Category (hasil scoring kuantil)',
            '5.878 customer'
        ) ?>
    </p>

    <div class="scoring-table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Dimensi</th>
                    <th>Jumlah Level</th>
                    <th>Kategori Atas</th>
                    <th>Kategori Bawah</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="dim-dot" style="background: var(--dim-recency)"></span> Recency</td>
                    <td>5 level</td>
                    <td>Skor 4–5 (transaksi terakhir relatif dekat)</td>
                    <td>Skor 1–3 (transaksi terakhir relatif lama)</td>
                    <td>Pembagian rata, 5 level penuh terbentuk</td>
                </tr>
                <tr>
                    <td><span class="dim-dot" style="background: var(--dim-frequency)"></span> Frequency</td>
                    <td>4 level</td>
                    <td>Skor 3–4 (lebih sering bertransaksi)</td>
                    <td>Skor 1–2 (lebih jarang bertransaksi)</td>
                    <td>Hanya 4 level terbentuk karena banyak customer memiliki Frequency identik (mis. sama-sama 1 kali), sehingga sebagian batas kuantil bertumpuk dan digabung otomatis</td>
                </tr>
                <tr>
                    <td><span class="dim-dot" style="background: var(--dim-monetary)"></span> Monetary</td>
                    <td>5 level</td>
                    <td>Skor 4–5 (nilai belanja besar)</td>
                    <td>Skor 1–3 (nilai belanja kecil)</td>
                    <td>Pembagian rata, 5 level penuh terbentuk</td>
                </tr>
            </tbody>
        </table>
    </div>

    <p class="section-note">
        Kombinasi 3 kategori (Atas/Bawah pada R, F, M) menghasilkan 2×2×2 = 8 kemungkinan pola,
        dan seluruh 8 pola tersebut benar-benar muncul pada data (tidak ada pola yang kosong).
    </p>
</section>

<!-- ============================================================ -->
<!-- DISTRIBUSI 8 SEGMEN -->
<!-- ============================================================ -->
<section class="page-section" id="distribusi-segmen">
    <h2 class="section-title">Distribusi 8 Segmen</h2>
    <div class="chart-card">
        <div class="chart-card__head">
            <h3>Jumlah Customer per Segmen RFM</h3>
            <?= render_data_source(
                'Distribusi Segmen RFM',
                'customer_rfm',
                'customer_rfm.RFM_Segment_ID = rfm_segment_ref.RFM_Segment_ID',
                'COUNT(Customer_ID) GROUP BY RFM_Segment_ID',
                '5.878 customer'
            ) ?>
        </div>
        <div id="chart-rfm-distribusi" class="chart-canvas chart-canvas--tall"></div>
        <p class="chart-hint">Klik salah satu batang untuk melihat daftar customer pada segmen tersebut di bagian Detail Customer.</p>
    </div>
</section>

<!-- ============================================================ -->
<!-- PROFIL SEGMEN -->
<!-- ============================================================ -->
<section class="page-section" id="profil-segmen">
    <h2 class="section-title">Profil Segmen</h2>
    <p class="section-desc">
        Rata-rata Recency, Frequency, dan Monetary tiap segmen.
        <?= render_data_source(
            'Profil Segmen RFM',
            'customer_rfm JOIN rfm_segment_ref',
            'customer_rfm.RFM_Segment_ID = rfm_segment_ref.RFM_Segment_ID',
            'AVG(Recency), AVG(Frequency), AVG(Monetary) GROUP BY RFM_Segment_ID',
            '5.878 customer'
        ) ?>
    </p>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Pola</th>
                    <th>Segmen</th>
                    <th>Jumlah</th>
                    <th>%</th>
                    <th>Rata Recency</th>
                    <th>Rata Frequency</th>
                    <th>Rata Monetary</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($profil_segmen as $s): ?>
                <tr>
                    <td><code><?= aman($s['kode_pola']) ?></code></td>
                    <td><?= aman($s['Segment_Name']) ?></td>
                    <td><?= aman(format_angka($s['jumlah_customer'])) ?></td>
                    <td><?= aman(format_angka($s['persentase'], 2)) ?>%</td>
                    <td><?= aman(format_angka((float) $s['rata_recency'], 2)) ?> hari</td>
                    <td><?= aman(format_angka((float) $s['rata_frequency'], 2)) ?></td>
                    <td><?= aman(format_angka((float) $s['rata_monetary'], 2)) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- ============================================================ -->
<!-- DETAIL CUSTOMER -->
<!-- ============================================================ -->
<section class="page-section" id="detail-customer">
    <h2 class="section-title">Detail Customer</h2>
    <p class="section-desc" id="rfm-detail-hint">
        <?php if ($segmen_dipilih === null): ?>
            Pilih salah satu segmen di bawah ini (atau klik batang pada grafik distribusi) untuk menampilkan daftar customer-nya di sini.
        <?php elseif (empty($detail_customer)): ?>
            Tidak ada customer pada segmen <?= aman($kode_segmen_dipilih) ?>.
        <?php else: ?>
            Menampilkan <?= count($detail_customer) ?> customer pertama pada segmen <?= aman($kode_segmen_dipilih) ?> — <?= aman($nama_segmen_dipilih) ?> (diurutkan dari Monetary tertinggi).
        <?php endif; ?>
    </p>
    <div class="detail-buttons">
        <?php foreach ($distribusi_segmen as $sg): ?>
        <a class="btn <?= $segmen_dipilih === (int) $sg['RFM_Segment_ID'] ? 'btn--primary' : 'btn--ghost' ?>"
           href="index.php?page=rfm&amp;segmen=<?= (int) $sg['RFM_Segment_ID'] ?>#detail-customer"
           title="<?= aman($sg['Segment_Name']) ?>"><?= aman($sg['kode_pola']) ?></a>
        <?php endforeach; ?>
    </div>

    <div class="table-scroll">
        <table class="data-table" id="rfm-detail-table">
            <thead>
                <tr>
                    <th>Customer ID</th>
                    <th>Country</th>
                    <th>Recency</th>
                    <th>Frequency</th>
                    <th>Monetary</th>
                    <th>RFM Code</th>
                </tr>
            </thead>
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
    window.__rfmData = <?= json_encode($distribusi_segmen, JSON_UNESCAPED_UNICODE) ?>;
</script>
