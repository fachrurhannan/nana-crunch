# Nana Crunch - Toko Keripik Pisang (CodeIgniter 3.1.13)

Storefront online (katalog rasa, keranjang, checkout, akun member, rewards, lacak pesanan), terminal kasir (POS), laporan, opname stok, retur, promo/pelanggan, dan manajemen pengguna berbasis peran.

## Instalasi (XAMPP / Laragon)
1. Salin folder ke `htdocs/nana`.
2. Jalankan Apache dan MySQL (MariaDB), pastikan `mod_rewrite` aktif.
3. phpMyAdmin > Import > `database/nana_banana.sql` (membuat database `nana_banana`; butuh MariaDB 10.0.2+, bawaan XAMPP).
4. Cek `application/config/database.php` (bawaan: root, tanpa password, `nana_banana`).
5. Buka `http://localhost/nana/cek.php`, pastikan semua hijau, lalu **hapus cek.php**.
6. Folder `uploads/products` dan `application/cache/sessions` harus dapat ditulis.

## Akun bawaan
| Peran | Username | Password |
|---|---|---|
| Admin | admin | admin123 |
| Manager | manager | manager123 |
| Kasir | kasir | kasir123 |

Ganti semua password sebelum dipakai sungguhan.

## Akses
- Staf login di `/login` (kasir/manager/gudang masuk ke halaman sesuai izin; panel `/admin` khusus admin).
- Izin tiap peran diatur admin di menu Akses.
- Login tidak lagi meminta kas awal shift.

## Sebelum online
- Ubah `ENVIRONMENT` di `index.php` ke `production`.
- Hapus `cek.php` dan kotak "Akun Demo" di `application/views/auth/login.php`.
- Taruh gambar QRIS toko di `assets/img/qris.png`.


## Catatan tampilan
- Tampilan toko online mengikuti UI/UX `templet figma` (aplikasi mobile krem, banner, lingkaran kategori, kartu produk, menu bawah).
- Panel admin dan kasir (POS) masih memakai tampilan gelap bawaan kerangka; fungsinya tidak diubah.
- Harga (Rp 15.000), stok (50 pack), jam buka, telepon, dan alamat di `config.php` adalah contoh; ubah sesuai kondisi sebenarnya.

## Struk otomatis WhatsApp
Lihat `docs/PANDUAN_WHATSAPP.md`. Singkatnya: impor `database/migrations/001_whatsapp_struk.sql`, salin `.env.example` menjadi `.env`, isi data WhatsApp Cloud API, buat template di Meta.

## Hak akses pemesanan dan harga menu
- Pemesanan (keranjang dan checkout) hanya untuk pelanggan; sesi admin/staf dialihkan ke area kerjanya dan tombol pesan disembunyikan. Transaksi di toko memakai Terminal Kasir.
- Harga tiap menu diatur di **Admin > Produk** (kolom harga bisa diedit langsung, atau lewat form Edit). Total pesanan selalu dihitung server dari harga menu di database x jumlah, bukan dari data kiriman browser.
- Database lama: jalankan `database/migrations/002_harga_menu.sql` (hanya mengubah menu yang masih berharga contoh Rp 15.000).
