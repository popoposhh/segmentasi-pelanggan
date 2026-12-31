# Dashboard Segmentasi Pelanggan — RFM, K-Means, dan Naive Bayes

Dashboard visualisasi hasil penelitian **"Analisis Segmentasi Pelanggan
Menggunakan Metode RFM dan K-Means pada Data Transaksi Retail untuk
Mendukung Pengambilan Keputusan Bisnis"**.

Dashboard ini adalah **lapisan visualisasi** atas hasil analisis yang sudah
selesai dikerjakan di Google Colab (preprocessing → RFM → K-Means →
Naive Bayes → Comparison). Seluruh angka yang ditampilkan berasal dari:

1. Query langsung ke database MySQL `segmentasi_pelanggan` (untuk data customer-level), atau
2. Dokumentasi hasil analisis di `config/research_constants.php` (untuk metrik evaluasi model — Silhouette Score, Inertia, Chi-Square, Cramer's V, ARI, metrik Naive Bayes — yang secara desain tidak tersimpan di skema database customer-level).

Dashboard **tidak menghitung ulang** RFM, K-Means, atau Naive Bayes dengan
cara apa pun. Seluruh model dijalankan di Google Colab; dashboard hanya membaca hasil akhirnya.

## 1. Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8.2 Native |
| Database | MySQL (XAMPP), akses lewat PDO + prepared statement |
| Frontend | HTML, CSS murni, JavaScript vanilla |
| Grafik | ApexCharts 3.45.2 (CDN) |
| Font | Fraunces + Inter (Google Fonts, CDN) |
| Version control | Git / GitHub |

Tidak ada Node.js, npm, Composer, atau framework frontend/backend tambahan
(Laravel/React/Vue/Bootstrap/Tailwind) — seluruh dependency eksternal
diambil lewat CDN, tanpa proses build.

## 2. Struktur Folder

```
dashboard_segmentasi_pelanggan/
├── index.php                  Router (?page=overview, ?page=rfm, dst)
├── config/
│   ├── database.php           Kredensial & koneksi PDO MySQL
│   └── research_constants.php Metrik evaluasi model yang tidak tersimpan di DB
├── database/
│   └── README.md              Dokumentasi skema database (referensi)
├── queries/                   Query SQL, satu file per topik halaman
│   ├── overview_queries.php
│   ├── rfm_queries.php
│   ├── kmeans_queries.php
│   ├── comparison_queries.php
│   └── customer_queries.php
├── api/                       Endpoint JSON untuk bagian interaktif
│   ├── customer.php           Pencarian & filter (Customer Explorer)
│   ├── rfm.php                Daftar customer per segmen RFM
│   └── kmeans.php             Daftar customer per cluster K-Means
├── includes/
│   ├── header.php / sidebar.php / footer.php
│   └── helpers.php            Fungsi bantu (format angka, badge sumber data)
├── pages/                     Satu file per halaman
│   ├── overview.php
│   ├── rfm.php
│   ├── kmeans.php
│   ├── naive_bayes.php
│   ├── comparison.php
│   ├── customer.php
│   ├── methodology.php
│   └── about.php
├── assets/
│   ├── css/                   variables / layout / components / pages
│   └── js/                    Satu file JS per halaman interaktif
├── dokumentasi/
│   └── metodologi_agile.md    Metodologi pengembangan sistem (Agile)
├── README.md
└── .gitignore
```

**Prinsip pemisahan:** query SQL selalu di `queries/`, tampilan di
`pages/`/`includes/`, styling di `assets/css/`, interaktivitas di
`assets/js/`. Setiap file punya satu tanggung jawab.

## 3. Cara Instalasi & Menjalankan

### Prasyarat
- XAMPP aktif (Apache + MySQL).
- Database `segmentasi_pelanggan` sudah ada dan terisi (5.878 customer pada
  `customers`/`customer_rfm`/`kmeans_clusters`, 8 baris `rfm_segment_ref`,
  4 baris `kmeans_cluster_ref`).

### Langkah
1. Extract folder ini ke `C:\xampp\htdocs\dashboard_segmentasi_pelanggan\`.
2. Pastikan Apache dan MySQL *Running* di XAMPP Control Panel.
3. Buka `http://localhost/dashboard_segmentasi_pelanggan/`.

### Jika username/password MySQL berbeda

Ubah 4 baris di `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'segmentasi_pelanggan');
define('DB_USER', 'root');   // ganti jika perlu
define('DB_PASS', '');       // ganti jika perlu
```
Tidak ada file lain yang perlu diubah.

## 4. Struktur Database

5 tabel yang **dibaca** (bukan dibuat) oleh dashboard — detail lengkap di `database/README.md`:

| Tabel | Isi |
|---|---|
| `customers` | Customer_ID, Country |
| `customer_rfm` | Recency, Frequency, Monetary, R/F/M Score & Category, RFM_Code, RFM_Segment_ID |
| `kmeans_clusters` | KMeans_Cluster per Customer_ID |
| `rfm_segment_ref` | 8 baris referensi nama segmen RFM |
| `kmeans_cluster_ref` | 4 baris referensi nama cluster K-Means |

## 5. Halaman Dashboard

| Halaman | Isi |
|---|---|
| **Overview** | KPI utama, Data Journey, distribusi 8 segmen & 4 cluster |
| **RFM** | Penjelasan metode, scoring, distribusi 8 segmen (interaktif), profil segmen, detail customer |
| **K-Means** | Penjelasan metode, transformasi & scaling, evaluasi K=2–10 (Elbow, Silhouette, stability ARI), alasan pemilihan K=4, distribusi & profil cluster (interaktif), detail customer |
| **Naive Bayes** | Tujuan model, fitur & target, confusion matrix, accuracy/precision/recall/F1, interpretasi |
| **Comparison** | Heatmap interaktif 8×4, distribusi berdampingan, Chi-Square, Cramer's V, ARI |
| **Customer Explorer** | Pencarian Customer ID + filter Country/Segmen/Cluster, hasil sebagai profile card |
| **Metodologi** | Dokumentasi dataset, preprocessing, RFM, K-Means, Naive Bayes, Comparison, Sensitivity Analysis, dan Metodologi Pengembangan Sistem (Agile) |
| **Tentang Penelitian** | Judul, tujuan, dataset, metode, hasil utama, fungsi dashboard |

## 6. Naive Bayes — Catatan Penting

Gaussian Naive Bayes pada dashboard ini **bukan metode segmentasi baru**.
Modelnya memprediksi label `KMeans_Cluster` dari fitur RFM (Recency,
Frequency, Monetary skala asli). Akurasi tinggi hanya menunjukkan bahwa
batas antar-cluster K-Means relatif konsisten terhadap fitur RFM — **bukan**
bukti independen bahwa jumlah atau bentuk cluster tersebut "paling benar".
Seluruh metrik (akurasi 91,75%, confusion matrix, dsb) adalah hasil
perhitungan nyata dari model, bukan angka ilustrasi.

## 7. Metodologi Pengembangan (Agile)

Dashboard dikembangkan secara iteratif: setiap halaman/fitur direncanakan,
dirancang, diimplementasikan, diuji, lalu dievaluasi sebelum lanjut ke
fitur berikutnya. Detail siklus iterasi ada di `dokumentasi/metodologi_agile.md`.
Agile di sini murni metodologi **pengembangan perangkat lunak**, terpisah
dari metodologi analisis data (RFM/K-Means/Naive Bayes).

## 8. Troubleshooting

**"Koneksi database gagal."**
Pastikan Apache & MySQL menyala, dan `DB_NAME` di `config/database.php`
sama persis dengan nama database di phpMyAdmin.

**Angka KPI kosong / grafik tidak muncul.**
Cek tabel `customers` dan `customer_rfm` benar-benar berisi data. Untuk
grafik, buka DevTools (F12) → Console, cek error terkait ApexCharts
(grafik dan font dimuat dari CDN, butuh koneksi internet aktif).

**Customer Explorer tidak menampilkan hasil.**
Cek Network tab di DevTools saat melakukan pencarian — pastikan permintaan
ke `api/customer.php` mengembalikan status 200, bukan 404/500.

## 9. Cara Menjelaskan Dashboard Saat Presentasi

1. **"Sumber datanya dari mana?"** — Database MySQL `segmentasi_pelanggan`,
   hasil akhir dari pipeline Colab (preprocessing → RFM → K-Means → Naive
   Bayes → Comparison). Dashboard tidak menghitung ulang apa pun.
2. **"Strukturnya bagaimana?"** — `index.php` sebagai router, satu file di
   `pages/` per halaman, query terpisah di `queries/`.
3. **"Angka ini dari query apa?"** — Buka file terkait di `queries/`, tunjukkan
   fungsi dan SQL-nya; atau klik badge "Sumber data" di dashboard untuk
   penjelasan ringkas (tabel, JOIN, agregasi).
4. **"Bagaimana grafiknya interaktif?"** — Tunjukkan bagian bawah file
   `pages/*.php` yang mengirim data lewat `window.__xxxData`, lalu file
   `assets/js/*.js` yang membaca data itu dan memanggil ApexCharts / fetch
   ke `api/*.php`.
5. **"Kenapa ada angka yang tidak dari database?"** — Buka
   `config/research_constants.php`: metrik evaluasi model (Silhouette,
   Cramer's V, ARI, metrik Naive Bayes) adalah hasil proses analisis di
   Colab, bukan data customer-level, sehingga didokumentasikan terpisah,
   bukan dihitung ulang di dashboard.
6. **"Bagaimana proses pengembangannya?"** — Jelaskan pendekatan Agile
   (lihat halaman Metodologi atau `dokumentasi/metodologi_agile.md`):
   iteratif per fitur, bukan sekali jalan.

---

*Dashboard dijalankan secara lokal untuk keperluan analisis dan presentasi
perkuliahan; tidak ada sistem autentikasi/login.*
