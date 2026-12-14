# PeduliPalestina - Week 13: CORS & API Integration

Week 13 menghubungkan frontend Laravel dengan REST API menggunakan `fetch()`, JWT Bearer token, `FormData`, dan konfigurasi CORS.

## Menjalankan

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Halaman utama PeduliPalestina tersedia di `http://127.0.0.1:8000/`. Demo integrasi frontend/API tersedia di `http://127.0.0.1:8000/api-demo`.

## Demo JWT

Seeder membuat akun berikut:

- Email: `demo@pedulipalestina.test`
- Password: `password`

Login di halaman demo menghasilkan Bearer token. Token disimpan sementara pada `sessionStorage` untuk GET, POST/PUT, dan DELETE `/api/programs`.

## CORS

Konfigurasi origin frontend tersedia di `config/cors.php`, termasuk `localhost:3000`, `localhost:5173`, dan `localhost:8000`.

## Checklist

- GET, POST, PUT, DELETE terhubung dengan frontend.
- Login dan protected API menggunakan JWT.
- Upload gambar memakai `FormData`.
- JSON response diproses dan ditampilkan.
- CRUD tetap terintegrasi dengan halaman Blade.
- File dan symlink storage dapat diakses.

```powershell
php artisan route:list --path=api
php artisan test
```
