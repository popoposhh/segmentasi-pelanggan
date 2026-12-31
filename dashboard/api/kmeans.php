<?php
/**
 * api/kmeans.php
 * ------------------------------------------------------------------
 * Endpoint untuk mengisi tabel "Detail Customer" di halaman K-Means,
 * dipanggil saat pengguna memilih salah satu dari 4 cluster.
 *
 * Input (GET): cluster_id (wajib, 0-3)
 * Output: JSON { status, data, message }
 * ------------------------------------------------------------------
 */

declare(strict_types=1);
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../queries/kmeans_queries.php';

try {
    $pdo = get_db_connection();

    $cluster_id = isset($_GET['cluster_id']) ? (int) $_GET['cluster_id'] : -1;

    if ($cluster_id < 0 || $cluster_id > 3) {
        echo json_encode([
            'status'  => 'error',
            'data'    => [],
            'message' => 'KMeans_Cluster tidak valid (harus 0-3).',
        ]);
        exit;
    }

    $hasil = get_customer_by_cluster($pdo, $cluster_id, 50);

    echo json_encode([
        'status'  => empty($hasil) ? 'empty' : 'ok',
        'data'    => $hasil,
        'message' => empty($hasil) ? 'Tidak ada customer pada cluster ini.' : '',
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'data'    => [],
        'message' => 'Terjadi kesalahan koneksi database.',
    ]);
}
