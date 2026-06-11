# Desktop App Kasir (Electron) - CoffeeShop

Wrap halaman PHP kasir menjadi aplikasi desktop.

## Struktur yang diharapkan
- `desktop_kasir/kasir/*` (salin dari folder `kasir/`)
- `desktop_kasir/foto/*` (salin dari folder `foto/`)
- `desktop_kasir/logo2.png`, `desktop_kasir/coofe.png`
- File PHP penting dari root jika direferensikan lintas halaman:
  - `login.php`, `proses_login.php`, `koneksi.php`, `logout.php`

## Jalankan
1. Pastikan PHP terinstall dan bisa dipanggil: `php -v`
2. Buka terminal di folder `desktop_kasir/`.
3. Jalankan:
   - `npm install`
   - `npm start`

App akan membuka:
- `http://localhost:3456/kasir/dashboard.php`

## Catatan gambar tetap terhubung
Halaman kasir menggunakan path relatif seperti `../foto/...` dan `../logo2.png`.
Karena `kasir/`, `foto/`, dan `logo2.png` berada pada level yang sama di folder `desktop_kasir/`, maka path tersebut tetap valid.

