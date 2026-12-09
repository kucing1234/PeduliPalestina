# PeduliPalestina - Week 11: JWT Authentication

Week 11 meneruskan REST API Week 10. `POST /api/login` menerbitkan JWT; seluruh endpoint `/api/programs` membutuhkan `Authorization: Bearer <token>`. Login memakai tabel `users` bawaan Laravel.

## Menjalankan dengan XAMPP

1. Nyalakan MySQL di XAMPP dan buat database `peduli_palestina` melalui phpMyAdmin.
2. Dari PowerShell, jalankan perintah berikut:

```powershell
Set-Location WEEK11
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
php artisan jwt:secret
php artisan config:clear
php artisan migrate
php artisan serve
```

`.env.example` memakai XAMPP default `root` dengan password kosong dan database yang sama dengan Week 10. Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` jika pengaturan MySQL lokal berbeda. Perintah `migrate` tidak menjalankan seeder ulang, sehingga data program Week 10 tidak terduplikasi. Jangan commit `.env` atau secret yang dihasilkan.

Buat akun lokal untuk pengujian Postman:

```powershell
php artisan tinker
```

Lalu jalankan di Tinker:

```php
App\Models\User::create([
	'name' => 'Postman User',
	'email' => 'user@example.com',
	'password' => 'password',
]);
```

Password di-hash otomatis oleh model. Kredensial contoh hanya untuk database lokal, jangan dipakai di production.

## API

| Method | Endpoint | Auth | Hasil |
|---|---|---|---|
| POST | `/api/login` | Tidak | `200` token, `401` kredensial salah, `422` input tidak valid |
| GET | `/api/auth/me` | Bearer JWT | `200` data user yang sedang login |
| GET | `/api/programs` | Bearer JWT | `200` daftar program |
| POST | `/api/programs` | Bearer JWT | `201` program dibuat |
| GET | `/api/programs/{id}` | Bearer JWT | `200` detail atau `404` |
| PUT/PATCH | `/api/programs/{id}` | Bearer JWT | `200` program diperbarui |
| DELETE | `/api/programs/{id}` | Bearer JWT | `200` konfirmasi hapus |

Login mengembalikan `access_token`, `token_type: bearer`, dan data user tanpa password. Request ke endpoint program tanpa token atau dengan token invalid menerima `401` JSON.

## Postman dan Test

Import `postman/Week11-JWT-Auth.postman_collection.json`. Pastikan server aktif di `http://127.0.0.1:8000`, lalu sesuaikan variable `email` dan `password` dengan akun yang dibuat. Collection berisi contoh GET `/api/auth/me`, GET/POST/PUT/DELETE `/api/programs`, dan tes kredensial/token gagal. Jalankan login sukses terlebih dahulu; token dan ID program akan diisi otomatis untuk request berikutnya.

```powershell
php artisan route:list --path=api
php artisan test
```

Test feature mencakup login sukses/gagal, token valid, token invalid, request tanpa token pada semua method program, serta CRUD API Week 10 dengan Bearer token.

## Checklist Week 11

- [x] Login API memverifikasi kredensial dan mengembalikan JWT.
- [x] Model `User` mengimplementasikan `JWTSubject`.
- [x] Guard `api` menggunakan driver JWT.
- [x] Seluruh route program diproteksi dengan `auth:api`.
- [x] Request tanpa token atau token invalid ditolak dengan status `401` JSON.
- [x] Feature test dan Postman Collection tersedia.
