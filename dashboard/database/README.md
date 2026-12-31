# Skema Database — `segmentasi_pelanggan`

Dokumen ini menjelaskan skema database yang **sudah dibuat sebelumnya**
melalui phpMyAdmin (lihat proses pembuatan dan validasi database pada
tahap penelitian sebelum dashboard ini dibangun). Dashboard **tidak**
membuat ulang atau mengubah struktur tabel ini — folder ini murni
dokumentasi referensi.

## Ringkasan Tabel

| Tabel | Jumlah Baris | Keterangan |
|---|---:|---|
| `customers` | 5.878 | Data induk customer (Customer_ID, Country) |
| `customer_rfm` | 5.878 | Nilai RFM & skor per customer, FK ke `rfm_segment_ref` |
| `kmeans_clusters` | 5.878 | Hasil cluster K-Means per customer, FK ke `kmeans_cluster_ref` |
| `rfm_segment_ref` | 8 | Referensi 8 segmen RFM Rule-Based |
| `kmeans_cluster_ref` | 4 | Referensi 4 cluster K-Means |

## Relasi (Foreign Key)

```
customers (Customer_ID) ──┬── customer_rfm (Customer_ID)
                           └── kmeans_clusters (Customer_ID)

rfm_segment_ref (RFM_Segment_ID) ── customer_rfm (RFM_Segment_ID)

kmeans_cluster_ref (KMeans_Cluster) ── kmeans_clusters (KMeans_Cluster)
```

## Catatan Penting

Skema ini bersifat **customer-level** (satu baris = satu customer),
bukan **transaction-level**. Artinya angka-angka seperti jumlah
transaksi mentah, jumlah transaksi valid, dan jumlah invoice unik
**tidak tersimpan di database ini** — angka tersebut adalah hasil
akhir tahap preprocessing yang dikerjakan di Python/Colab, dan
didokumentasikan secara statis di `config/research_constants.php`
pada aplikasi dashboard.

Begitu pula metrik evaluasi model (Silhouette Score, Chi-Square,
Cramer's V, ARI) — metrik-metrik ini adalah hasil proses analisis,
bukan data transaksional, sehingga juga didokumentasikan di file
konstanta yang sama, bukan disimpan sebagai tabel database.

## Cara Import
1. Di phpMyAdmin, buat database baru bernama `segmentasi_pelanggan`.
2. Buka database itu, pilih tab **Import**, pilih `segmentasi_pelanggan.sql`, lalu jalankan.
