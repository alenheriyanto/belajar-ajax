# Toko Kita: project latihan AJAX & jQuery

Project pendamping materi **Belajar AJAX & jQuery dengan Laravel**.
Dimulai dari CRUD produk **biasa** (setiap aksi reload halaman), lalu diubah sedikit demi sedikit
menjadi CRUD **AJAX** (tanpa reload), sampai bisa export ke Excel dan PDF.

## Menjalankan

**Dengan Docker** (tanpa install PHP/Composer):

```bash
docker compose up -d --build
```

Buka http://localhost:8200. Port lain: `APP_PORT=8080 docker compose up -d`.

**Tanpa Docker** (PHP 8.2+ dan Composer):

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Titik simpan per modul (git tag)

Setiap tag adalah kondisi project **setelah** modul tersebut selesai.

| Tag | Isi |
|---|---|
| `00-awal` | CRUD biasa: halaman tambah/edit terpisah, hapus lewat form, semua reload |
| `01-jquery` | jQuery dipasang di layout |
| `02-ajax-pertama` | Halaman `/demo`: form biasa vs form AJAX. Token CSRF untuk AJAX dipasang di layout |
| `03-get-json` | Tabel produk dimuat lewat AJAX dari `/products/data` (JSON) |
| `04-live-search` | Pencarian langsung saat mengetik (debounce) |
| `05-post-validasi` | Tambah produk lewat modal + AJAX, error validasi 422 ditampilkan per kolom |
| `06-put-delegation` | Edit produk lewat modal + AJAX (PUT), event delegation |
| `07-delete` | Hapus produk lewat AJAX (DELETE) |
| `08-pagination` | Pagination AJAX |
| `09-export` / `selesai` | Export Excel (.xlsx) dan PDF, lewat link biasa dan AJAX (Blob) |

Modul 1 (Dasar jQuery) dan Modul 10 (Debugging) di materi tidak menambah kode baru selain yang ada di tabel.

### Untuk pemateri

Mulai live coding dari awal di branch baru:

```bash
git switch -c live 00-awal
```

Lompat ke modul tertentu (misalnya kalau waktu mepet atau kode error di depan kelas).
**Perubahan yang belum di-commit akan hilang**:

```bash
git reset --hard 05-post-validasi
```

Lihat perubahan satu modul (berguna untuk persiapan):

```bash
git diff 04-live-search 05-post-validasi
```

Mulai tag `09-export` ada library baru. Setelah pindah ke tag itu, jalankan `composer install`
(dengan Docker: `docker compose exec app composer install`).

### Untuk peserta

Ambil kondisi awal saja, lalu ikuti live coding:

```bash
git switch -c latihan 00-awal
```

## Catatan export (tag `09-export`)

Butuh ekstensi PHP `zip` dan `gd`. Di XAMPP, hapus tanda `;` di depan `extension=zip` dan `extension=gd`
di `php.ini`, lalu restart Apache. Di Docker sudah terpasang.
