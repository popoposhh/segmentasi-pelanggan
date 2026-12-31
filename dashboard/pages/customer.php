<?php
/**
 * pages/customer.php
 * ------------------------------------------------------------------
 * Customer Explorer: pencarian dan filter customer, hasil ditampilkan
 * sebagai profile card lewat pemanggilan api/customer.php via fetch().
 * ------------------------------------------------------------------
 */

require_once __DIR__ . '/../queries/customer_queries.php';

$pdo = get_db_connection();

$daftar_country = get_daftar_country($pdo);
$daftar_segmen  = get_daftar_segmen_rfm($pdo);
$daftar_cluster = get_daftar_cluster_kmeans($pdo);

$js_halaman = 'customer.js';
?>

<div class="topbar">
    <div>
        <p class="topbar__eyebrow">Pencarian Data</p>
        <h1 class="topbar__title">Customer Explorer</h1>
    </div>
    <p class="topbar__desc">Cari customer berdasarkan ID, atau saring berdasarkan negara, segmen RFM, dan cluster K-Means.</p>
</div>

<section class="page-section">
    <div class="search-panel">
        <div class="search-panel__row">
            <input type="text" id="cx-customer-id" class="search-input" placeholder="Cari Customer ID (contoh: 12346)" inputmode="numeric">
            <button type="button" id="cx-search-btn" class="btn btn--primary">Cari</button>
            <button type="button" id="cx-reset-btn" class="btn btn--ghost">Reset</button>
        </div>
        <div class="search-panel__filters">
            <select id="cx-filter-country" class="search-select">
                <option value="">Semua Negara</option>
                <?php foreach ($daftar_country as $c): ?>
                <option value="<?= aman($c) ?>"><?= aman($c) ?></option>
                <?php endforeach; ?>
            </select>

            <select id="cx-filter-segment" class="search-select">
                <option value="">Semua Segmen RFM</option>
                <?php foreach ($daftar_segmen as $s): ?>
                <option value="<?= $s['RFM_Segment_ID'] ?>"><?= aman($s['Segment_Name']) ?></option>
                <?php endforeach; ?>
            </select>

            <select id="cx-filter-cluster" class="search-select">
                <option value="">Semua Cluster K-Means</option>
                <?php foreach ($daftar_cluster as $c): ?>
                <option value="<?= $c['KMeans_Cluster'] ?>">Cluster <?= $c['KMeans_Cluster'] ?> — <?= aman($c['Segment_Name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <p id="cx-status" class="section-note">Masukkan Customer ID atau pilih filter, lalu klik Cari. Hasil menampilkan maksimal 50 customer.</p>

    <div id="cx-results" class="customer-card-grid"></div>
</section>
