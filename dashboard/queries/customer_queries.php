<?php
/**
 * queries/customer_queries.php
 * ------------------------------------------------------------------
 * Query untuk Customer Explorer: pencarian Customer ID, filter
 * (Country, RFM Segment, KMeans Cluster), dan daftar opsi filter.
 * ------------------------------------------------------------------
 */

/**
 * Cari customer berdasarkan kombinasi filter opsional.
 * Semua parameter opsional; kalau semua kosong, mengembalikan
 * sejumlah baris pertama (dibatasi $limit) sebagai default.
 *
 * Table : customers JOIN customer_rfm JOIN rfm_segment_ref
 *         JOIN kmeans_clusters JOIN kmeans_cluster_ref
 * Query : prepared statement, WHERE dibangun dinamis dari filter yang diisi
 */
function search_customers(
    PDO $pdo,
    ?string $customer_id = null,
    ?string $country = null,
    ?int $rfm_segment_id = null,
    ?int $kmeans_cluster = null,
    int $limit = 50
): array {
    $where  = [];
    $params = [];

    if ($customer_id !== null && $customer_id !== '') {
        $where[] = 'c.Customer_ID LIKE :customer_id';
        $params[':customer_id'] = '%' . $customer_id . '%';
    }
    if ($country !== null && $country !== '') {
        $where[] = 'c.Country = :country';
        $params[':country'] = $country;
    }
    if ($rfm_segment_id !== null) {
        $where[] = 'cr.RFM_Segment_ID = :rfm_segment_id';
        $params[':rfm_segment_id'] = $rfm_segment_id;
    }
    if ($kmeans_cluster !== null) {
        $where[] = 'kc.KMeans_Cluster = :kmeans_cluster';
        $params[':kmeans_cluster'] = $kmeans_cluster;
    }

    $sql = '
        SELECT
            c.Customer_ID,
            c.Country,
            cr.Recency, cr.Frequency, cr.Monetary,
            cr.R_Score, cr.F_Score, cr.M_Score,
            cr.RFM_Code,
            rsr.Segment_Name AS RFM_Segment,
            kc.KMeans_Cluster,
            kcr.Segment_Name AS KMeans_Segment
        FROM customers c
        JOIN customer_rfm cr        ON c.Customer_ID = cr.Customer_ID
        JOIN rfm_segment_ref rsr    ON cr.RFM_Segment_ID = rsr.RFM_Segment_ID
        JOIN kmeans_clusters kc     ON c.Customer_ID = kc.Customer_ID
        JOIN kmeans_cluster_ref kcr ON kc.KMeans_Cluster = kcr.KMeans_Cluster
    ';

    if (!empty($where)) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }

    $sql .= ' ORDER BY c.Customer_ID ASC LIMIT :lim';

    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

/**
 * Daftar negara unik untuk dropdown filter.
 * Table : customers
 */
function get_daftar_country(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT DISTINCT Country FROM customers ORDER BY Country ASC');
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

/**
 * Daftar 8 segmen RFM untuk dropdown filter.
 * Table : rfm_segment_ref
 */
function get_daftar_segmen_rfm(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT RFM_Segment_ID, Segment_Name FROM rfm_segment_ref ORDER BY RFM_Segment_ID ASC');
    return $stmt->fetchAll();
}

/**
 * Daftar 4 cluster K-Means untuk dropdown filter.
 * Table : kmeans_cluster_ref
 */
function get_daftar_cluster_kmeans(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT KMeans_Cluster, Segment_Name FROM kmeans_cluster_ref ORDER BY KMeans_Cluster ASC');
    return $stmt->fetchAll();
}
