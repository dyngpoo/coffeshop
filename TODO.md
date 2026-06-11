# TODO

## Kasir Desktop (Electron + PHP)

- [x] Perbaiki notfound yang berasal dari path gambar sidebar `../assets/coofe.png` (assets folder tidak ada) -> `../coofe.png`.
- [x] Perbaiki redirect logout/login yang masih memakai path absolut `/KKP_DESIGN/...` sehingga file `login.php` tidak ditemukan.
- [ ] Verifikasi semua halaman kasir (dashboard/tambah_keranjang/hitung_total/bayar) sudah tidak ada redirect `../login.php` yang salah.
- [ ] Buat script build untuk menghasilkan EXE (karena saat ini belum ada script `dist`).
- [ ] Tambahkan config packaging (asar, icon, dll) jika dibutuhkan.

## Cara Jalankan
- `npm start`

