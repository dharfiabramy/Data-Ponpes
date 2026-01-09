Panduan singkat setup proyek

1. Jalankan migrasi dan seed (jika perlu):

   php artisan migrate --seed

2. Buat symlink storage agar file yang diupload dapat diakses lewat browser:

   php artisan storage:link

3. Pastikan folder storage/app/public dan public/storage dapat ditulis oleh web server.

4. Jika ingin memperkecil ukuran gambar atau melakukan crop otomatis, pertimbangkan menginstall package Intervention Image:

   composer require intervention/image

   Dan gunakan di controller untuk resize sebelum menyimpan.

5. Jika masih ada masalah upload, cek konfigurasi PHP berikut di php.ini:
   - upload_max_filesize
   - post_max_size

6. Untuk development, jalankan dev server dan build assets:

   npm install
   npm run dev
   php artisan serve
