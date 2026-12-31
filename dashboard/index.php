<?php
/**
 * index.php
 * ------------------------------------------------------------------
 * Router sederhana. Semua halaman diakses lewat:
 *   index.php?page=overview
 *   index.php?page=rfm
 *   index.php?page=kmeans
 *   ...dst
 *
 * Tidak menggunakan framework routing -- cukup whitelist array,
 * supaya mudah dijelaskan: "kalau ?page= cocok dengan salah satu
 * kunci di sini, file pages/<kunci>.php yang di-include."
 * ------------------------------------------------------------------
 */

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

// Whitelist halaman yang valid -> nama file & judul tab browser.
// Kalau ?page= tidak ada di daftar ini, otomatis fallback ke overview.
$halaman_valid = [
    'overview'    => 'Overview',
    'rfm'         => 'Analisis RFM',
    'kmeans'      => 'Analisis K-Means',
    'naive_bayes' => 'Naive Bayes',
    'comparison'  => 'Perbandingan RFM & K-Means',
    'customer'    => 'Customer Explorer',
    'methodology' => 'Metodologi Penelitian',
    'about'       => 'Tentang Penelitian',
];

$page = $_GET['page'] ?? 'overview';
if (!array_key_exists($page, $halaman_valid)) {
    $page = 'overview';
}

$judul_halaman = $halaman_valid[$page];
$file_halaman  = __DIR__ . '/pages/' . $page . '.php';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>
<main class="main-content">
    <?php require $file_halaman; ?>
</main>
<?php
require_once __DIR__ . '/includes/footer.php';
