<?php
/**
 * includes/helpers.php
 * ------------------------------------------------------------------
 * Kumpulan fungsi kecil yang dipakai berulang di banyak halaman,
 * supaya tidak ada logika yang disalin-tempel di berbagai file.
 * ------------------------------------------------------------------
 */

/**
 * Format angka gaya Indonesia: pemisah ribuan titik, desimal koma.
 * Contoh: format_angka(77352.96) -> "77.352,96"
 */
function format_angka(float $angka, int $desimal = 0): string
{
    return number_format($angka, $desimal, ',', '.');
}

/**
 * Escape output ke HTML dengan aman. Bungkus tipis dari
 * htmlspecialchars supaya konsisten dipakai di semua file view.
 */
function aman(?string $teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

/**
 * Menentukan apakah sebuah item sidebar sedang aktif,
 * dibandingkan dengan parameter ?page= saat ini.
 */
function is_active_page(string $page_key): bool
{
    $current = $_GET['page'] ?? 'overview';
    return $current === $page_key;
}

/**
 * Render badge kecil "Data Source" yang bisa diklik untuk membuka
 * panel penjelasan asal data (tabel, JOIN, agregasi).
 *
 * Dipakai di setiap KPI/grafik/tabel utama sesuai kebutuhan transparansi data.
 *
 * @param string $judul       Judul singkat sumber data, misal "Distribusi Segmen RFM"
 * @param string $tabel       Nama tabel (atau beberapa tabel yang di-JOIN)
 * @param string $join        Penjelasan JOIN, kosongkan jika tidak ada JOIN
 * @param string $agregasi    Penjelasan perhitungan/agregasi, misal "COUNT(Customer_ID) GROUP BY RFM_Segment_ID"
 * @param string $jumlah_data Jumlah baris/record yang terlibat, misal "5.878 customer"
 */
function render_data_source(
    string $judul,
    string $tabel,
    string $join,
    string $agregasi,
    string $jumlah_data
): string {
    static $counter = 0;
    $counter++;
    $modal_id = 'ds-modal-' . $counter;

    ob_start();
    ?>
    <button type="button" class="data-source-trigger" onclick="document.getElementById('<?= $modal_id ?>').classList.add('is-open')">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="16" x2="12" y2="12"></line>
            <line x1="12" y1="8" x2="12.01" y2="8"></line>
        </svg>
        Sumber data
    </button>

    <div class="data-source-modal" id="<?= $modal_id ?>">
        <div class="data-source-modal__backdrop" onclick="document.getElementById('<?= $modal_id ?>').classList.remove('is-open')"></div>
        <div class="data-source-modal__panel">
            <div class="data-source-modal__header">
                <span>Data Source</span>
                <button type="button" onclick="document.getElementById('<?= $modal_id ?>').classList.remove('is-open')" aria-label="Tutup">&times;</button>
            </div>
            <h4><?= aman($judul) ?></h4>
            <dl>
                <dt>Table</dt>
                <dd><code><?= aman($tabel) ?></code></dd>

                <?php if ($join !== ''): ?>
                <dt>JOIN</dt>
                <dd><code><?= aman($join) ?></code></dd>
                <?php endif; ?>

                <dt>Calculation</dt>
                <dd><code><?= aman($agregasi) ?></code></dd>

                <dt>Records</dt>
                <dd><?= aman($jumlah_data) ?></dd>
            </dl>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
