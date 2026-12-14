# PeduliPalestina - Week 12: File Storage & Upload

Program menambahkan fitur upload gambar. Gambar divalidasi sebagai JPG/JPEG/PNG/WEBP maksimal 2048 KB, disimpan pada disk `public/programs`, dan path-nya dicatat pada kolom `image`.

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

Buka `http://127.0.0.1:8000/programs/create` untuk menguji upload.

## Fitur

- Migration menambahkan kolom `image`.
- Form create/edit menggunakan `enctype="multipart/form-data"`.
- Web controller memvalidasi dan menyimpan gambar.
- Mengubah atau menghapus program juga menghapus gambar lama bila diperlukan.
- API menerima gambar melalui field `image` dan mengembalikan `image_url`.
- Halaman daftar menampilkan gambar dari `public/storage`.

```powershell
php artisan test
```
