Quick manual test steps

1. Tambah Guru:
   - Buka /guru/create
   - Isi Nama, Jenis Kelamin, upload foto JPG <= 2MB
   - Submit, seharusnya muncul toast "Data guru berhasil ditambahkan" dan foto muncul di detail

2. Edit Guru (ubah hanya Jenis Kelamin):
   - Buka /guru/{id}/edit
   - Ubah jenis kelamin, biarkan tanggal lahir kosong
   - Submit, seharusnya redirect ke detail dengan toast "anda berhasil mengedit data" dan jenis kelamin ter-update

3. Tambah/Edit Santri: cek preview foto, validasi ukuran/format, lihat hasil di halaman detail

4. Cek error handling: coba upload file >2MB atau non-image -> seharusnya muncul pesan di bawah input

5. Cek storage: pastikan file tersimpan di storage/app/public/foto-*
