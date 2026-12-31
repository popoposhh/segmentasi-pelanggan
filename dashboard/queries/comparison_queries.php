<?php
/**
 * queries/comparison_queries.php
 * ------------------------------------------------------------------
 * Query untuk halaman Comparison (pages/comparison.php): crosstab
 * 8 segmen RFM x 4 cluster K-Means, dan kombinasi terbesar.
 * ------------------------------------------------------------------
 */

/**
 * Crosstab jumlah customer per kombinasi (RFM_Segment_ID, KMeans_Cluster).
 * Dikembalikan sebagai daftar datar (flat list); disusun ulang jadi
 * matriks 8x4 di sisi PHP/JS pemanggil, supaya query tetap sederhana.
 *
 * Table : customer_rfm JOIN rfm_segment_ref JOIN kmeans_clusters JOIN kmeans_cluster_ref
 * JOIN  : customer_rfm.RFM_Segment_ID = rfm_segment_ref.RFM_Segment_ID
 *         customer_rfm.Customer_ID   = kmeans_clusters.Customer_ID
 *         kmeans_clusters.KMeans_Cluster = kmeans_cluster_ref.KMeans_Cluster
 * Query : COUNT(*) GROUP BY RFM_Segment_ID, KMeans_Cluster
 */
function get_crosstab_rfm_kmeans(PDO $pdo): array
{
    $stmt = $pdo->query('
        SELECT
            rsr.RFM_Segment_ID,
            rsr.Segment_Name  AS rfm_segment_name,
            rsr.R_Category,
            rsr.F_Category,
            rsr.M_Category,
            kcr.KMeans_Cluster,
            kcr.Segment_Name  AS kmeans_segment_name,
            COUNT(*)          AS jumlah_customer
        FROM customer_rfm cr
        JOIN rfm_segment_ref rsr    ON cr.RFM_Segment_ID = rsr.RFM_Segment_ID
        JOIN kmeans_clusters kc     ON cr.Customer_ID    = kc.Customer_ID
        JOIN kmeans_cluster_ref kcr ON kc.KMeans_Cluster  = kcr.KMeans_Cluster
        GROUP BY rsr.RFM_Segment_ID, rsr.Segment_Name, rsr.R_Category, rsr.F_Category, rsr.M_Category,
                 kcr.KMeans_Cluster, kcr.Segment_Name
        ORDER BY rsr.RFM_Segment_ID, kcr.KMeans_Cluster
    ');
    $hasil = $stmt->fetchAll();

    foreach ($hasil as &$baris) {
        $baris['kode_pola'] =
            strtoupper(substr($baris['R_Category'], 0, 1)) .
            strtoupper(substr($baris['F_Category'], 0, 1)) .
            strtoupper(substr($baris['M_Category'], 0, 1));
    }
    unset($baris);

    return $hasil;
}

/**
 * Kombinasi (segmen RFM x cluster K-Means) dengan jumlah customer
 * terbanyak -- dipakai untuk menyorot temuan utama di halaman Comparison.
 *
 * Query : sama seperti crosstab, diurutkan DESC, LIMIT 1
 */
function get_kombinasi_terbesar(PDO $pdo): array
{
    $stmt = $pdo->query('
        SELECT
            rsr.Segment_Name  AS rfm_segment_name,
            rsr.R_Category, rsr.F_Category, rsr.M_Category,
            kcr.KMeans_Cluster,
            kcr.Segment_Name  AS kmeans_segment_name,
            COUNT(*)          AS jumlah_customer
        FROM customer_rfm cr
        JOIN rfm_segment_ref rsr    ON cr.RFM_Segment_ID = rsr.RFM_Segment_ID
        JOIN kmeans_clusters kc     ON cr.Customer_ID    = kc.Customer_ID
        JOIN kmeans_cluster_ref kcr ON kc.KMeans_Cluster  = kcr.KMeans_Cluster
        GROUP BY rsr.Segment_Name, rsr.R_Category, rsr.F_Category, rsr.M_Category,
                 kcr.KMeans_Cluster, kcr.Segment_Name
        ORDER BY jumlah_customer DESC
        LIMIT 1
    ');
    $baris = $stmt->fetch();
    if ($baris) {
        $baris['kode_pola'] =
            strtoupper(substr($baris['R_Category'], 0, 1)) .
            strtoupper(substr($baris['F_Category'], 0, 1)) .
            strtoupper(substr($baris['M_Category'], 0, 1));
    }
    return $baris ?: [];
}
