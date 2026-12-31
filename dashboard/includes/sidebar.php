<?php
/**
 * includes/sidebar.php
 * ------------------------------------------------------------------
 * Navigasi utama dashboard. Struktur menu didefinisikan sebagai
 * array supaya mudah ditambah/diubah dari satu tempat, tanpa
 * mengulang markup HTML untuk tiap item.
 *
 * 'submenu' berupa anchor (#id-section) menuju bagian di dalam
 * halaman yang sama -- sesuai keputusan desain bahwa tidak semua
 * submenu perlu jadi file halaman terpisah.
 * ------------------------------------------------------------------
 */

$menu_utama = [
    [
        'key'   => 'overview',
        'icon'  => '🏠',
        'label' => 'Overview',
        'href'  => 'index.php?page=overview',
    ],
    [
        'key'   => 'rfm',
        'icon'  => '📊',
        'label' => 'RFM',
        'href'  => 'index.php?page=rfm',
        'submenu' => [
            ['label' => 'Tentang RFM',        'anchor' => 'tentang-rfm'],
            ['label' => 'Pengolahan Data',    'anchor' => 'pengolahan-data'],
            ['label' => 'RFM Scoring',        'anchor' => 'rfm-scoring'],
            ['label' => 'Distribusi 8 Segmen','anchor' => 'distribusi-segmen'],
            ['label' => 'Profil Segmen',      'anchor' => 'profil-segmen'],
            ['label' => 'Detail Customer',    'anchor' => 'detail-customer'],
        ],
    ],
    [
        'key'   => 'kmeans',
        'icon'  => '🤖',
        'label' => 'K-Means',
        'href'  => 'index.php?page=kmeans',
        'submenu' => [
            ['label' => 'Tentang K-Means',       'anchor' => 'tentang-kmeans'],
            ['label' => 'Pengolahan Data',        'anchor' => 'pengolahan-data'],
            ['label' => 'Transformasi & Scaling', 'anchor' => 'transformasi-scaling'],
            ['label' => 'Evaluasi K=2-10',         'anchor' => 'evaluasi-k'],
            ['label' => 'Pemilihan K=4',           'anchor' => 'pemilihan-k'],
            ['label' => 'Distribusi 4 Cluster',    'anchor' => 'distribusi-cluster'],
            ['label' => 'Profil Cluster',          'anchor' => 'profil-cluster'],
            ['label' => 'Detail Customer',         'anchor' => 'detail-customer'],
        ],
    ],
    [
        'key'   => 'naive_bayes',
        'icon'  => '🧮',
        'label' => 'Naive Bayes',
        'href'  => 'index.php?page=naive_bayes',
        'submenu' => [
            ['label' => 'Tentang Naive Bayes', 'anchor' => 'tentang-naive-bayes'],
            ['label' => 'Input & Target',       'anchor' => 'input-target'],
            ['label' => 'Hasil Prediksi',        'anchor' => 'hasil-prediksi'],
            ['label' => 'Evaluasi Model',        'anchor' => 'evaluasi-model'],
            ['label' => 'Interpretasi',          'anchor' => 'interpretasi'],
        ],
    ],
    [
        'key'   => 'comparison',
        'icon'  => '🔄',
        'label' => 'Comparison',
        'href'  => 'index.php?page=comparison',
        'submenu' => [
            ['label' => 'RFM × K-Means',        'anchor' => 'rfm-x-kmeans'],
            ['label' => 'Heatmap',               'anchor' => 'heatmap'],
            ['label' => 'Distribusi',            'anchor' => 'distribusi'],
            ['label' => 'Analisis Perbedaan',    'anchor' => 'analisis-perbedaan'],
        ],
    ],
    [
        'key'   => 'customer',
        'icon'  => '👤',
        'label' => 'Customer Explorer',
        'href'  => 'index.php?page=customer',
    ],
    [
        'key'   => 'methodology',
        'icon'  => '📚',
        'label' => 'Metodologi',
        'href'  => 'index.php?page=methodology',
    ],
    [
        'key'   => 'about',
        'icon'  => 'ℹ️',
        'label' => 'Tentang Penelitian',
        'href'  => 'index.php?page=about',
    ],
];
?>
<aside class="sidebar">
    <div class="sidebar__brand">
        <span class="sidebar__brand-mark">RFM+KM</span>
        <div class="sidebar__brand-text">
            <strong>Segmentasi Pelanggan</strong>
            <small>RFM &amp; K-Means Analysis</small>
        </div>
    </div>

    <nav class="sidebar__nav">
        <?php foreach ($menu_utama as $item): ?>
            <?php $aktif = is_active_page($item['key']); ?>

            <?php if (!empty($item['submenu'])): ?>
                <div class="sidebar__group <?= $aktif ? 'is-open' : '' ?>">
                    <button type="button" class="sidebar__group-toggle <?= $aktif ? 'is-active' : '' ?>">
                        <span class="sidebar__icon"><?= $item['icon'] ?></span>
                        <span class="sidebar__label"><?= aman($item['label']) ?></span>
                        <svg class="sidebar__chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>
                    <div class="sidebar__submenu">
                        <a href="<?= aman($item['href']) ?>" class="sidebar__submenu-link sidebar__submenu-link--main">
                            Buka halaman <?= aman($item['label']) ?>
                        </a>
                        <?php foreach ($item['submenu'] as $sub): ?>
                            <a href="<?= aman($item['href']) ?>#<?= aman($sub['anchor']) ?>" class="sidebar__submenu-link">
                                <?= aman($sub['label']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?= aman($item['href']) ?>" class="sidebar__link <?= $aktif ? 'is-active' : '' ?>">
                    <span class="sidebar__icon"><?= $item['icon'] ?></span>
                    <span class="sidebar__label"><?= aman($item['label']) ?></span>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar__footer">
        <span>Sumber data: MySQL</span>
        <code>segmentasi_pelanggan</code>
    </div>
</aside>
