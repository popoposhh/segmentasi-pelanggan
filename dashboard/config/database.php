<?php
/**
 * config/database.php
 * ------------------------------------------------------------------
 * Satu-satunya file yang menyimpan kredensial koneksi MySQL.
 * Jika username/password MySQL di komputermu berbeda dari default
 * XAMPP, cukup ubah 4 konstanta di bawah ini — tidak ada file lain
 * yang perlu disentuh.
 * ------------------------------------------------------------------
 */

// --- Ubah bagian ini sesuai konfigurasi MySQL di komputermu ---
define('DB_HOST', 'localhost');
define('DB_NAME', 'segmentasi_pelanggan');
define('DB_USER', 'root');
define('DB_PASS', '');          // default XAMPP: kosong
// ----------------------------------------------------------------

/**
 * Membuka koneksi PDO ke MySQL.
 * Dipanggil oleh setiap file di folder queries/ dan api/.
 *
 * @return PDO
 */
function get_db_connection(): PDO
{
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

    $options = [
        // Lempar exception kalau query gagal, supaya error tidak diam-diam diabaikan
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        // Hasil fetch berupa associative array (nama kolom sebagai key)
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        // Gunakan prepared statement asli MySQL, bukan emulasi PHP
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        return new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        // Di lingkungan pengembangan lokal, tampilkan pesan yang jelas.
        // Pesan asli PDO disembunyikan dari pengguna akhir, dicatat untuk developer.
        http_response_code(500);
        die(
            '<div style="font-family: sans-serif; padding: 24px; color: #7a1f1f; background:#fdecec; border:1px solid #f3c2c2; border-radius:8px; margin:24px;">' .
            '<strong>Koneksi database gagal.</strong><br>' .
            'Pastikan Apache dan MySQL sudah berjalan di XAMPP Control Panel, ' .
            'dan database <code>' . DB_NAME . '</code> sudah dibuat.<br><br>' .
            '<em>Detail teknis (hanya tampil di lingkungan lokal): ' . htmlspecialchars($e->getMessage()) . '</em>' .
            '</div>'
        );
    }
}
