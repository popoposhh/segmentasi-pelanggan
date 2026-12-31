<?php
/**
 * api/rfm.php
 * ------------------------------------------------------------------
 * Endpoint untuk mengisi tabel "Detail Customer" di halaman RFM,
 * dipanggil saat pengguna memilih salah satu dari 8 segmen.
 *
 * Input (GET): segment_id (wajib, 1-8)
 * Output: JSON { status, data, message }
 * ------------------------------------------------------------------
 */

declare(strict_types=1);
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../queries/rfm_queries.php';

try {
    $pdo = get_db_connection();

    $segment_id = isset($_GET['segment_id']) ? (int) $_GET['segment_id'] : 0;

    if ($segment_id < 1 || $segment_id > 8) {
        echo json_encode([
            'status'  => 'error',
            'data'    => [],
            'message' => 'RFM_Segment_ID tidak valid (harus 1-8).',
        ]);
        exit;
    }

    $hasil = get_customer_by_segmen($pdo, $segment_id, 50);

    echo json_encode([
        'status'  => empty($hasil) ? 'empty' : 'ok',
        'data'    => $hasil,
        'message' => empty($hasil) ? 'Tidak ada customer pada segmen ini.' : '',
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'data'    => [],
        'message' => 'Terjadi kesalahan koneksi database.',
    ]);
}
