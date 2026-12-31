<?php
/**
 * api/customer.php
 * ------------------------------------------------------------------
 * Endpoint pencarian customer untuk Customer Explorer.
 * Dipanggil lewat fetch() dari assets/js/customer.js.
 *
 * Input (GET):
 *   customer_id     (opsional, partial match)
 *   country         (opsional, exact match)
 *   rfm_segment_id  (opsional, exact match)
 *   kmeans_cluster  (opsional, exact match)
 *
 * Output: JSON { status: "ok"|"empty"|"error", data: [...], message: "" }
 * ------------------------------------------------------------------
 */

declare(strict_types=1);
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../queries/customer_queries.php';

try {
    $pdo = get_db_connection();

    $customer_id    = isset($_GET['customer_id']) ? trim((string) $_GET['customer_id']) : null;
    $country        = isset($_GET['country']) && $_GET['country'] !== '' ? (string) $_GET['country'] : null;
    $rfm_segment_id = isset($_GET['rfm_segment_id']) && $_GET['rfm_segment_id'] !== '' ? (int) $_GET['rfm_segment_id'] : null;
    $kmeans_cluster = isset($_GET['kmeans_cluster']) && $_GET['kmeans_cluster'] !== '' ? (int) $_GET['kmeans_cluster'] : null;

    // Validasi ringan: customer_id kalau diisi harus berupa digit saja
    if ($customer_id !== null && $customer_id !== '' && !ctype_digit($customer_id)) {
        echo json_encode([
            'status'  => 'error',
            'data'    => [],
            'message' => 'Customer ID hanya boleh berisi angka.',
        ]);
        exit;
    }

    $hasil = search_customers(
        $pdo,
        $customer_id,
        $country,
        $rfm_segment_id,
        $kmeans_cluster,
        50
    );

    echo json_encode([
        'status'  => empty($hasil) ? 'empty' : 'ok',
        'data'    => $hasil,
        'message' => empty($hasil) ? 'Tidak ada customer yang cocok dengan pencarian.' : '',
    ]);
} catch (PDOException $e) {
    // Detail teknis TIDAK dikirim ke client, hanya pesan umum
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'data'    => [],
        'message' => 'Terjadi kesalahan koneksi database.',
    ]);
}
