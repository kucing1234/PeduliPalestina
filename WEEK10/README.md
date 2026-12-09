# PeduliPalestina - Week 10: Controller, Routing, Validation & REST API

Week 10 melanjutkan aplikasi Laravel dari `WEEK9`. CRUD halaman web tetap tersedia di `/programs`; API JSON memakai controller terpisah agar response web dan API tidak saling mengganggu. Validasi nama program dibatasi maksimal 100 karakter.

## Cara Menjalankan

Dari PowerShell pada folder repository:

```powershell
Set-Location WEEK10
composer install
Copy-Item .env.example .env
php artisan key:generate
if (-not (Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite }
php artisan migrate --seed
php artisan serve
```

Halaman CRUD: `http://127.0.0.1:8000/programs`.

## Endpoint API

Kirim header `Accept: application/json` dan `Content-Type: application/json` untuk request dengan body.

| Method | Endpoint | Hasil |
|---|---|---|
| GET | `/api/programs` | Daftar program, status 200 |
| POST | `/api/programs` | Buat program, status 201 |
| GET | `/api/programs/{id}` | Detail program, status 200 atau 404 |
| PUT/PATCH | `/api/programs/{id}` | Ubah program, status 200 |
| DELETE | `/api/programs/{id}` | Hapus program, status 200 |

Contoh body POST/PUT:

```json
{
	"nama": "Pendidikan",
	"deskripsi": "Program di bidang pendidikan."
}
```

Input tidak valid menghasilkan status 422 dengan pesan validasi bahasa Indonesia. Endpoint API menampilkan field `id`, `nama`, dan `deskripsi`; kolom tambahan Week 9 tetap dipakai oleh tampilan web dan mendapat nilai default saat program dibuat melalui API.

## Struktur Week 10

- `app/Http/Controllers/ProgramController.php`: CRUD web dan validasi form.
- `app/Http/Controllers/Api/ProgramController.php`: response JSON untuk CRUD API.
- `routes/web.php`: route aplikasi web Week 9.
- `routes/api.php`: `Route::apiResource('programs', ...)`.
- `bootstrap/app.php`: registrasi route API Laravel 13.
- `tests/Feature/ProgramApiTest.php`: pengujian endpoint, status code, 404, dan validasi.

Verifikasi route dan jalankan test:

```powershell
php artisan route:list --path=api/programs
php artisan test
```

## Checklist Week 10

- [x] CRUD web tetap ditangani `ProgramController`.
- [x] Validasi web dan API mewajibkan nama/deskripsi; nama maksimal 100 karakter.
- [x] Route API GET, POST, detail, update, dan delete tersedia.
- [x] API mengembalikan JSON dengan status 200, 201, 404, dan 422 sesuai hasil request.
- [x] Test otomatis mencakup skenario API pada spesifikasi.
