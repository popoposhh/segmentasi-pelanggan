<?php
/**
 * queries/rfm_queries.php
 * ------------------------------------------------------------------
 * Semua query SQL untuk halaman RFM (pages/rfm.php).
 * ------------------------------------------------------------------
 */

require_once __DIR__ . '/common_queries.php';

/**
 * Distribusi 8 segmen RFM lengkap dengan kode pola (AAA, AAB, dst)
 * yang diturunkan dari R/F/M Category.
 *
 * Table : customer_rfm JOIN rfm_segment_ref
 * JOIN  : customer_rfm.RFM_Segment_ID = rfm_segment_ref.RFM_Segment_ID
 * Query : COUNT(Customer_ID) GROUP BY RFM_Segment_ID
 */
function get_distribusi_segmen_rfm(PDO $pdo): array
{
    $stmt = $pdo->query('
        SELECT
            rsr.RFM_Segment_ID,
            rsr.Segment_Name,
            rsr.R_Category,
            rsr.F_Category,
            rsr.M_Category,
            COUNT(cr.Customer_ID) AS jumlah_customer
        FROM customer_rfm cr
        JOIN rfm_segment_ref rsr ON cr.RFM_Segment_ID = rsr.RFM_Segment_ID
        GROUP BY rsr.RFM_Segment_ID, rsr.Segment_Name, rsr.R_Category, rsr.F_Category, rsr.M_Category
        ORDER BY rsr.RFM_Segment_ID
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
 * Profil tiap segmen: jumlah customer, persentase, rata-rata R/F/M.
 *
 * Table : customer_rfm JOIN rfm_segment_ref
 * Query : COUNT, AVG(Recency), AVG(Frequency), AVG(Monetary) GROUP BY RFM_Segment_ID
 */
function get_profil_segmen_rfm(PDO $pdo): array
{
    $stmt = $pdo->query('
        SELECT
            rsr.RFM_Segment_ID,
            rsr.Segment_Name,
            rsr.R_Category,
            rsr.F_Category,
            rsr.M_Category,
            COUNT(cr.Customer_ID)   AS jumlah_customer,
            AVG(cr.Recency)         AS rata_recency,
            AVG(cr.Frequency)       AS rata_frequency,
            AVG(cr.Monetary)        AS rata_monetary
        FROM customer_rfm cr
        JOIN rfm_segment_ref rsr ON cr.RFM_Segment_ID = rsr.RFM_Segment_ID
        GROUP BY rsr.RFM_Segment_ID, rsr.Segment_Name, rsr.R_Category, rsr.F_Category, rsr.M_Category
        ORDER BY rsr.RFM_Segment_ID
    ');
    $total = get_total_customer($pdo);
    $hasil = $stmt->fetchAll();

    foreach ($hasil as &$baris) {
        $baris['kode_pola'] =
            strtoupper(substr($baris['R_Category'], 0, 1)) .
            strtoupper(substr($baris['F_Category'], 0, 1)) .
            strtoupper(substr($baris['M_Category'], 0, 1));
        $baris['persentase'] = $total > 0
            ? round(($baris['jumlah_customer'] / $total) * 100, 2)
            : 0;
    }
    unset($baris);

    return $hasil;
}

/**
 * Daftar customer dalam satu segmen RFM tertentu (dipakai oleh
 * api/rfm.php untuk mengisi tabel "Detail Customer" saat sebuah
 * segmen dipilih di halaman RFM).
 *
 * Table : customers JOIN customer_rfm JOIN rfm_segment_ref
 * Query : SELECT ... WHERE RFM_Segment_ID = ? LIMIT ?
 */
function get_customer_by_segmen(PDO $pdo, int $segment_id, int $limit = 50): array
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
        JOIN customer_rfm cr ON c.Customer_ID = cr.Customer_ID
        WHERE cr.RFM_Segment_ID = :segment_id
        ORDER BY cr.Monetary DESC
        LIMIT :lim
    ');
    $stmt->bindValue(':segment_id', $segment_id, PDO::PARAM_INT);
    $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}
