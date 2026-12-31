<?php
/**
 * queries/overview_queries.php
 * ------------------------------------------------------------------
 * Semua query SQL untuk halaman Overview dikumpulkan di sini,
 * terpisah dari file tampilan (pages/overview.php). Tujuannya:
 * kalau dosen bertanya "angka ini dari query apa?", jawabannya
 * selalu ada di satu file ini, bukan tersebar di antara HTML.
 *
 * Setiap fungsi menerima $pdo (koneksi PDO) sebagai parameter,
 * bukan membuat koneksi sendiri -- supaya satu koneksi dipakai
 * ulang untuk semua query dalam satu request halaman.
 * ------------------------------------------------------------------
 */

require_once __DIR__ . '/common_queries.php';
require_once __DIR__ . '/rfm_queries.php';     // get_distribusi_segmen_rfm()
require_once __DIR__ . '/kmeans_queries.php';  // get_distribusi_cluster_kmeans()

/**
 * Ringkasan agregat RFM (total & rata-rata Monetary, Frequency, Recency).
 * Table  : customer_rfm
 * Query  : SUM(Monetary), AVG(Monetary), AVG(Frequency), AVG(Recency)
 */
function get_ringkasan_rfm(PDO $pdo): array
{
    $stmt = $pdo->query('
        SELECT
            SUM(Monetary)   AS total_monetary,
            AVG(Monetary)   AS rata_monetary,
            AVG(Frequency)  AS rata_frequency,
            AVG(Recency)    AS rata_recency
        FROM customer_rfm
    ');
    return $stmt->fetch();
}
