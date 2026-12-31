<?php
/**
 * queries/kmeans_queries.php
 * ------------------------------------------------------------------
 * Semua query SQL untuk halaman K-Means (pages/kmeans.php).
 * ------------------------------------------------------------------
 */

require_once __DIR__ . '/common_queries.php';

/**
 * Distribusi 4 cluster K-Means.
 * Table : kmeans_clusters JOIN kmeans_cluster_ref
 * Query : COUNT(Customer_ID) GROUP BY KMeans_Cluster
 */
function get_distribusi_cluster_kmeans(PDO $pdo): array
{
    $stmt = $pdo->query('
        SELECT
            kcr.KMeans_Cluster,
            kcr.Segment_Name,
            COUNT(kc.Customer_ID) AS jumlah_customer
        FROM kmeans_clusters kc
        JOIN kmeans_cluster_ref kcr ON kc.KMeans_Cluster = kcr.KMeans_Cluster
        GROUP BY kcr.KMeans_Cluster, kcr.Segment_Name
        ORDER BY kcr.KMeans_Cluster
    ');
    return $stmt->fetchAll();
}

/**
 * Profil tiap cluster: jumlah, persentase, rata-rata R/F/M.
 * Table : kmeans_clusters JOIN kmeans_cluster_ref JOIN customer_rfm
 * Query : COUNT, AVG(Recency), AVG(Frequency), AVG(Monetary) GROUP BY KMeans_Cluster
 */
function get_profil_cluster_kmeans(PDO $pdo): array
{
    $stmt = $pdo->query('
        SELECT
            kcr.KMeans_Cluster,
            kcr.Segment_Name,
            COUNT(kc.Customer_ID) AS jumlah_customer,
            AVG(cr.Recency)       AS rata_recency,
            AVG(cr.Frequency)     AS rata_frequency,
            AVG(cr.Monetary)      AS rata_monetary
        FROM kmeans_clusters kc
        JOIN kmeans_cluster_ref kcr ON kc.KMeans_Cluster = kcr.KMeans_Cluster
        JOIN customer_rfm cr ON kc.Customer_ID = cr.Customer_ID
        GROUP BY kcr.KMeans_Cluster, kcr.Segment_Name
        ORDER BY kcr.KMeans_Cluster
    ');
    $total = get_total_customer($pdo);
    $hasil = $stmt->fetchAll();

    foreach ($hasil as &$baris) {
        $baris['persentase'] = $total > 0
            ? round(($baris['jumlah_customer'] / $total) * 100, 2)
            : 0;
    }
    unset($baris);

    return $hasil;
}

/**
 * Daftar customer dalam satu cluster K-Means tertentu (dipakai oleh
 * api/kmeans.php untuk tabel "Detail Customer").
 *
 * Table : customers JOIN kmeans_clusters JOIN customer_rfm
 * Query : SELECT ... WHERE KMeans_Cluster = ? LIMIT ?
 */
function get_customer_by_cluster(PDO $pdo, int $cluster_id, int $limit = 50): array
{
    $stmt = $pdo->prepare('
        SELECT
            c.Customer_ID,
            c.Country,
            cr.Recency,
            cr.Frequency,
            cr.Monetary,
            cr.RFM_Code
        FROM customers c
        JOIN kmeans_clusters kc ON c.Customer_ID = kc.Customer_ID
        JOIN customer_rfm cr ON c.Customer_ID = cr.Customer_ID
        WHERE kc.KMeans_Cluster = :cluster_id
        ORDER BY cr.Monetary DESC
        LIMIT :lim
    ');
    $stmt->bindValue(':cluster_id', $cluster_id, PDO::PARAM_INT);
    $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}
