# Metodologi Pengembangan Sistem — Agile

Dokumen ini menjelaskan pendekatan pengembangan **dashboard** (perangkat lunak),
terpisah dari metodologi analisis data (RFM, K-Means, Naive Bayes) yang
dijelaskan di halaman Metodologi pada dashboard maupun dokumentasi penelitian.

## Kenapa Agile

Dashboard ini dibangun secara **iteratif**: setiap halaman/fitur dikerjakan,
diuji, dan dievaluasi sebelum lanjut ke fitur berikutnya, bukan direncanakan
dan dikerjakan sekaligus di awal lalu diuji di akhir. Pendekatan ini dipilih
karena kebutuhan tampilan dan interaksi tiap halaman (Overview, RFM, K-Means,
Naive Bayes, Comparison, Customer Explorer) cukup berbeda satu sama lain,
sehingga lebih mudah dikembangkan dan diverifikasi secara bertahap per unit
fitur.

> Catatan: pendekatan ini menerapkan prinsip dasar Agile (iteratif, bertahap,
> ada evaluasi tiap iterasi). Tidak ada klaim penggunaan kerangka kerja Scrum
> formal (tidak ada sprint terjadwal, backlog board, atau peran Scrum Master),
> karena proses pengembangannya tidak melalui praktik-praktik tersebut secara
> eksplisit.

## Siklus Iterasi

Setiap iterasi pengembangan mencakup lima aktivitas berikut:

### 1. Planning
Menentukan kebutuhan pada iterasi tersebut: halaman atau fitur apa yang akan
dibangun, data apa yang dibutuhkan dari database, dan bagaimana keterkaitannya
dengan hasil penelitian yang sudah ada (RFM, K-Means, Naive Bayes, Comparison).

### 2. Design
Merancang struktur untuk fitur tersebut: query SQL yang diperlukan (folder
`queries/`), endpoint API jika fitur bersifat interaktif (folder `api/`), dan
tampilan (folder `pages/`, `assets/css/`) — mengikuti struktur modular dan
identitas visual yang sudah ditetapkan di awal (sidebar navy, kartu putih,
palet warna fungsional).

### 3. Development
Implementasi kode untuk fitur tersebut: query database, halaman PHP, styling,
dan interaktivitas JavaScript (grafik ApexCharts, pemanggilan API).

### 4. Testing
Pengujian fitur yang baru dibangun: memastikan query mengembalikan data yang
benar dan konsisten dengan hasil penelitian, endpoint API menangani kasus
data ditemukan/tidak ditemukan/error, serta tampilan berfungsi dan responsif.

### 5. Evaluation / Review
Peninjauan hasil iterasi — termasuk umpan balik langsung dari pengguna
(mahasiswa peneliti) — untuk menentukan penyesuaian yang dibawa ke iterasi
berikutnya (contoh: penghapusan label status pengembangan dari antarmuka,
penambahan halaman Naive Bayes yang sebelumnya belum ada).

## Riwayat Iterasi pada Project Ini

| Iterasi | Fokus | Hasil |
|---|---|---|
| 1 | Fondasi: struktur folder, koneksi database, layout & sidebar, halaman Overview | Overview berfungsi penuh, membaca data langsung dari MySQL |
| 2 | Halaman RFM, K-Means, Comparison, Customer Explorer, endpoint API | Seluruh halaman analisis utama selesai dan interaktif |
| 3 | Penambahan Naive Bayes (fitur baru), penghapusan label status pengembangan, penambahan dokumentasi Agile | Dashboard menjadi produk akhir yang lengkap, bukan lagi tampilan "dalam pengembangan" |

## Prinsip yang Dipertahankan di Setiap Iterasi

- Database MySQL (`segmentasi_pelanggan`) selalu menjadi sumber data utama;
  tidak ada perhitungan ulang RFM/K-Means/Naive Bayes di sisi dashboard.
- Setiap fitur baru mengikuti struktur modular yang sama (query terpisah dari
  tampilan, tampilan terpisah dari styling).
- Setiap query dan endpoint memakai PDO dengan prepared statement.
