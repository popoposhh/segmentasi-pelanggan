<?php
/**
 * includes/footer.php
 * ------------------------------------------------------------------
 * Penutup markup dan pemuatan file JavaScript. $js_halaman diisi
 * oleh masing-masing file di pages/ untuk memuat script khusus
 * halaman tersebut (misal overview.js hanya dimuat di halaman Overview).
 * ------------------------------------------------------------------
 */
$js_halaman = $js_halaman ?? null;
?>
    </div><!-- /.app-shell -->

    <script src="assets/js/app.js?v=<?= (int) @filemtime(__DIR__ . '/../assets/js/app.js') ?>"></script>
    <?php if ($js_halaman): ?>
        <script src="assets/js/<?= aman($js_halaman) ?>?v=<?= (int) @filemtime(__DIR__ . '/../assets/js/' . $js_halaman) ?>"></script>
    <?php endif; ?>
</body>
</html>
