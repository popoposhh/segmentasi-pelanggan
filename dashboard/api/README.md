# Folder `api/`

Endpoint PHP yang mengembalikan data JSON, dipanggil lewat `fetch()` dari
JavaScript untuk bagian dashboard yang interaktif tanpa reload halaman.

| Endpoint | Dipanggil dari | Fungsi |
|---|---|---|
| `customer.php` | `assets/js/customer.js` | Pencarian & filter customer (Customer Explorer) |
| `rfm.php` | `assets/js/rfm.js` | Daftar customer dalam satu segmen RFM terpilih |
| `kmeans.php` | `assets/js/kmeans.js` | Daftar customer dalam satu cluster K-Means terpilih |

Setiap endpoint mengembalikan bentuk JSON yang sama:
```json
{ "status": "ok | empty | error", "data": [...], "message": "..." }
```
Semua query memakai PDO prepared statement — tidak ada input pengguna
yang digabungkan langsung ke string SQL.
