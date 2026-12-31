<?php
/**
 * config/research_constants.php
 * ------------------------------------------------------------------
 * PENTING - BACA INI SEBELUM MENGUBAH APA PUN DI FILE INI.
 *
 * Skema database MySQL (5 tabel) menyimpan data HASIL AKHIR pada
 * level customer (5.878 baris). Skema ini TIDAK menyimpan data
 * transaksi mentah/baris invoice, dan TIDAK menyimpan metrik evaluasi
 * model (Silhouette Score, Inertia, Chi-Square, Cramer's V, ARI,
 * skewness) karena metrik-metrik itu adalah hasil proses analisis
 * (Python/Colab), bukan data transaksional/customer-level.
 *
 * Angka yang BISA dihitung langsung dari database (mis. distribusi
 * segmen, profil rata-rata RFM per cluster) SENGAJA TIDAK didaftar
 * di sini -- angka itu diambil lewat query SQL di folder queries/,
 * supaya "database sebagai source of truth" benar-benar berlaku.
 *
 * File ini HANYA berisi angka yang tidak mungkin di-query dari
 * skema database yang ada.
 * ------------------------------------------------------------------
 */

return [

    // -----------------------------------------------------------
    // Dataset & Preprocessing (Sumber: audit Online Retail II)
    // -----------------------------------------------------------
    'dataset' => [
        'nama_dataset'            => 'Online Retail II',
        'total_baris_mentah'      => 1067371,
        'total_baris_valid'       => 779425,
        'total_invoice_unik'      => 36969,
        'rentang_tanggal_mulai'   => '2009-12-01',
        'rentang_tanggal_selesai' => '2011-12-09',
        'jumlah_sheet_sumber'     => 2,
    ],

    'preprocessing_steps' => [
        [
            'nama'  => 'Customer ID kosong',
            'aksi'  => 'Dikeluarkan',
            'alasan'=> 'Transaksi tanpa Customer ID tidak dapat dikaitkan ke customer tertentu, sehingga tidak dapat dipakai untuk analisis RFM pada level customer.',
        ],
        [
            'nama'  => 'Invoice cancellation (awalan "C")',
            'aksi'  => 'Dikeluarkan',
            'alasan'=> 'Cancellation bukan transaksi pembelian; jika dibiarkan, Frequency dan Monetary customer akan terhitung salah.',
        ],
        [
            'nama'  => 'Quantity ≤ 0',
            'aksi'  => 'Dikeluarkan',
            'alasan'=> 'Quantity ≤ 0 di luar cancellation merupakan koreksi stok internal, bukan transaksi pelanggan.',
        ],
        [
            'nama'  => 'Price ≤ 0',
            'aksi'  => 'Dikeluarkan',
            'alasan'=> 'Price ≤ 0 bukan transaksi jual-beli riil (barang gratis/penyesuaian akuntansi).',
        ],
        [
            'nama'  => 'Duplikat (overlap periode sumber data)',
            'aksi'  => 'Dikeluarkan',
            'alasan'=> 'Baris identik yang muncul akibat tumpang tindih dua sheet sumber data (1-9 Desember 2010).',
        ],
        [
            'nama'  => 'Duplikat lain (di luar periode overlap)',
            'aksi'  => 'Dikeluarkan setelah dianalisis',
            'alasan'=> 'Baris identik persis pada invoice yang sama, dianggap kesalahan input/pemindaian berulang.',
        ],
        [
            'nama'  => 'Kode non-produk (POST, DOT, M, dll)',
            'aksi'  => 'Dikecualikan dari perhitungan Monetary',
            'alasan'=> 'Bukan nilai pembelian produk (ongkos kirim, penyesuaian akuntansi, dsb), tetapi baris transaksi tetap dipertahankan untuk Recency & Frequency.',
        ],
        [
            'nama'  => 'Outlier ekstrem (Quantity/Monetary sangat tinggi)',
            'aksi'  => 'Dipertahankan pada model utama',
            'alasan'=> 'Dianggap representasi customer valid (kemungkinan pembeli grosir), bukan kesalahan data. Pengaruhnya terhadap clustering diuji melalui sensitivity analysis, bukan dihapus begitu saja.',
        ],
    ],

    // -----------------------------------------------------------
    // Transformasi fitur untuk K-Means (Sumber: uji skewness Colab)
    // -----------------------------------------------------------
    'transformasi' => [
        'skewness_sebelum' => [
            'recency'   => 0.887,
            'frequency' => 12.637,
            'monetary'  => 25.377,
        ],
        'skewness_sesudah_log1p' => [
            'frequency' => 1.001,
            'monetary'  => -0.164,
        ],
        'metode' => 'log1p pada Frequency dan Monetary (Recency tetap skala asli), dilanjutkan StandardScaler pada ketiga fitur untuk kebutuhan K-Means.',
    ],

    // -----------------------------------------------------------
    // Evaluasi K-Means K=2 s.d. K=10
    // Sumber: Elbow (Inertia), Silhouette Score, Stability ARI - Colab
    // -----------------------------------------------------------
    'kmeans_evaluasi' => [
        2  => ['inertia' => 9025.99, 'silhouette' => 0.4160, 'ari_stability' => 0.9930],
        3  => ['inertia' => 5875.40, 'silhouette' => 0.3996, 'ari_stability' => null],
        4  => ['inertia' => 4678.94, 'silhouette' => 0.3581, 'ari_stability' => 0.9653],
        5  => ['inertia' => 3820.67, 'silhouette' => 0.3604, 'ari_stability' => 0.9651],
        6  => ['inertia' => 3285.35, 'silhouette' => 0.3414, 'ari_stability' => null],
        7  => ['inertia' => 2937.04, 'silhouette' => 0.3313, 'ari_stability' => null],
        8  => ['inertia' => 2575.83, 'silhouette' => 0.3400, 'ari_stability' => null],
        9  => ['inertia' => 2324.21, 'silhouette' => 0.3213, 'ari_stability' => null],
        10 => ['inertia' => 2158.62, 'silhouette' => 0.3140, 'ari_stability' => null],
    ],

    'kmeans_k_terpilih' => 4,

    'kmeans_alasan_pemilihan_k' => 'Berdasarkan evaluasi Silhouette Score, kestabilan clustering menggunakan Adjusted Rand Index (ARI), ukuran tiap cluster, serta karakteristik RFM yang dihasilkan, penelitian ini menggunakan K=4.',

    // -----------------------------------------------------------
    // Perbandingan RFM Rule-Based vs K-Means
    // Sumber: uji Cramer's V dan ARI - Colab
    // -----------------------------------------------------------
    'comparison' => [
        'chi_square' => 7171.01,
        'dof'        => 21,
        'cramers_v'  => 0.6377,
        'ari'        => 0.3288,
    ],

    // -----------------------------------------------------------
    // Naive Bayes (Gaussian Naive Bayes)
    // Sumber: notebook 04_Naive_Bayes, dihitung dari model sebenarnya
    // (bukan disimpan di database karena ini metrik evaluasi model,
    // bukan data customer-level).
    //
    // Target   : KMeans_Cluster
    // Fitur    : Recency, Frequency, Monetary (skala asli, tanpa transformasi
    //            log1p/StandardScaler -- GaussianNB mengasumsikan distribusi
    //            normal per fitur per kelas, dihitung langsung dari data)
    // Split    : train_test_split(test_size=0.2, random_state=42, stratify=y)
    // -----------------------------------------------------------
    'naive_bayes' => [
        'model'        => 'Gaussian Naive Bayes',
        'target'       => 'KMeans_Cluster',
        'fitur'        => ['Recency', 'Frequency', 'Monetary'],
        'n_train'      => 4702,
        'n_test'       => 1176,
        'random_state' => 42,
        'accuracy'          => 0.9175,
        'precision_macro'   => 0.9300,
        'recall_macro'      => 0.8977,
        'f1_macro'          => 0.9091,
        'precision_weighted'=> 0.9210,
        'recall_weighted'   => 0.9175,
        'f1_weighted'       => 0.9161,
        // Baris = kelas aktual (KMeans_Cluster 0-3), Kolom = kelas prediksi
        'confusion_matrix' => [
            [131, 48,  0,   0],
            [3,   340, 23,  7],
            [0,   7,   285, 4],
            [0,   5,   0,   323],
        ],
        'per_kelas' => [
            0 => ['precision' => 0.9776, 'recall' => 0.7318, 'f1' => 0.8371, 'support' => 179],
            1 => ['precision' => 0.8500, 'recall' => 0.9115, 'f1' => 0.8797, 'support' => 373],
            2 => ['precision' => 0.9253, 'recall' => 0.9628, 'f1' => 0.9437, 'support' => 296],
            3 => ['precision' => 0.9671, 'recall' => 0.9848, 'f1' => 0.9758, 'support' => 328],
        ],
    ],

    // -----------------------------------------------------------
    // Sensitivity Analysis
    // Sumber: uji sensitivitas - Colab
    // -----------------------------------------------------------
    'sensitivity' => [
        'monetary_nol' => [
            'jumlah_customer' => 26,
            'ari_vs_utama'    => 0.9587,
            'keterangan'      => 'Customer dengan Monetary = 0 dipertahankan dalam model utama karena pengaruhnya terhadap struktur cluster sangat kecil (ARI mendekati kestabilan alami K=4).',
        ],
        'outlier' => [
            'jumlah_customer' => 59,
            'ari_vs_utama'    => 0.8276,
            'keterangan'      => 'Outlier ekstrem tetap dipertahankan dalam model utama sebagai representasi customer valid, bukan kesalahan data. Pengaruhnya terhadap struktur cluster lebih terasa dibanding kasus Monetary = 0, dan didokumentasikan sebagai keterbatasan penelitian.',
        ],
    ],

];
