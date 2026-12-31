# Analisis Segmentasi Pelanggan Menggunakan RFM dan K-Means

**UAS Pengembangan Sistem Informasi**

## Anggota Kelompok

| Nama | NIM |
|---|---|
| Anggi Putri Lestari | 2413030075 |
| Delia Selvi Angie | 2413030084 |
| Nabella Putri Kumalla | 2413030093 |

## Deskripsi Project

Project ini menganalisis data transaksi retail (dataset Online Retail II dari UCI) untuk mengelompokkan 5.878 pelanggan, sebagai pendukung pengambilan keputusan bisnis. Pelanggan disegmentasi dengan dua cara, yaitu RFM Rule-Based (Recency, Frequency, Monetary) yang menghasilkan 8 segmen, dan K-Means Clustering yang menghasilkan 4 cluster. Kedua hasil tersebut kemudian dibandingkan.

Gaussian Naive Bayes dipakai untuk memprediksi label cluster K-Means dari nilai RFM, dengan akurasi 91,75% pada data uji. Hasil analisis ditampilkan dalam dashboard web berbasis PHP dan MySQL.

## Fitur Dashboard

Overview, RFM, K-Means, Naive Bayes, Comparison, Customer Explorer, Metodologi, dan Tentang Penelitian.

## Teknologi

Python (Google Colab), PHP 8.2, MySQL (XAMPP), HTML, CSS, JavaScript, ApexCharts. Pengembangan sistem menggunakan metode Agile.

## Struktur Folder

- `analisis/` : notebook preprocessing sampai evaluasi beserta hasilnya
- `dashboard/` : aplikasi web dan file database

## Cara Menjalankan Dashboard

1. Salin folder `dashboard` ke `C:\xampp\htdocs\`, ganti namanya menjadi `segmentasi`, lalu jalankan Apache dan MySQL.
2. Di phpMyAdmin, buat database `segmentasi_pelanggan`, lalu import `dashboard/database/segmentasi_pelanggan.sql`.
3. Buka `http://localhost/segmentasi/`.

## Catatan Data

Dataset mentah dan `clean_transactions.csv` tidak disertakan karena ukurannya besar. File bersih dibuat melalui `analisis/01_Data_Preprocessing.ipynb`.
