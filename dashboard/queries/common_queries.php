<?php
/**
 * queries/common_queries.php
 * ------------------------------------------------------------------
 * Fungsi query yang dipakai bersama oleh lebih dari satu halaman
 * (Overview, RFM, K-Means, About). Di-include lewat require_once
 * dari tiap file queries/*.php supaya tidak error "undefined function".
 * ------------------------------------------------------------------
 */

/**
 * Jumlah total customer.
 * Table  : customers
 * Query  : SELECT COUNT(*) FROM customers
 */
if (!function_exists('get_total_customer')) {
    function get_total_customer(PDO $pdo): int
    {
        $stmt = $pdo->query('SELECT COUNT(*) AS total FROM customers');
        return (int) $stmt->fetch()['total'];
    }
}
