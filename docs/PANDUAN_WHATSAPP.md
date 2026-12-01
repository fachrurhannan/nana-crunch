# Panduan Struk Otomatis WhatsApp (Nana Crunch)

## 1. Cara kerja
1. Begitu pelanggan berhasil membuat pesanan (checkout), sistem otomatis memproses struk. Admin tidak perlu menekan apa pun.
2. Sistem membuat struk PDF dari data pesanan di database, mengunggahnya ke WhatsApp Cloud API, lalu mengirim ke nomor `orders.phone` milik pesanan itu saja.
3. Hasilnya tampil di kartu **Struk WhatsApp** pada halaman detail: status, riwayat, dan tombol kirim ulang bila gagal.
4. Struk hanya dikirim **sekali** per pesanan (baris `wa_receipts.order_id` bersifat UNIQUE dan diklaim secara atomik). Refresh halaman atau perubahan status berikutnya (Diproses, Siap Diambil, Selesai) tidak mengirim ulang. Kirim ulang hanya tersedia bila statusnya **Gagal**.
5. Jika WhatsApp gagal, status pesanan tetap tersimpan; admin melihat pesan kegagalan dan bisa menekan **Kirim Ulang Struk**.

## 2. Pasang di database
Impor `database/migrations/001_whatsapp_struk.sql` lewat phpMyAdmin pada database `nana_banana` (membuat tabel `wa_receipts` dan `wa_receipt_logs`; data lama tidak berubah). Jika Anda mengimpor ulang `database/nana_banana.sql`, tabel ini sudah termasuk.

## 3. Siapkan WhatsApp Business Cloud API
1. Buka https://developers.facebook.com > **My Apps > Create App** > tipe **Business** > tambahkan produk **WhatsApp**.
2. Di **WhatsApp > API Setup** catat **Phone number ID**.
3. Token:
   - Uji coba: gunakan *temporary access token* (berlaku 24 jam).
   - Produksi: **Business Settings > Users > System Users** > buat System User (Admin) > beri aset aplikasi dan akun WhatsApp > **Generate token** dengan izin `whatsapp_business_messaging` dan `whatsapp_business_management` (token permanen).
4. Mode uji: tambahkan nomor pelanggan penguji di **API Setup > To** (maks. 5 nomor, verifikasi kode). Untuk nomor pelanggan sungguhan, nomor pengirim harus sudah didaftarkan dan diverifikasi sebagai nomor bisnis, dan akun bisnis Anda terverifikasi.

## 4. Buat template pesan (wajib untuk pesan pertama ke pelanggan)
WhatsApp hanya mengizinkan pesan bebas dalam 24 jam setelah pelanggan membalas. Karena struk dikirim oleh toko lebih dulu, gunakan template.

**WhatsApp Manager > Message templates > Create template**
- Kategori: **Utility**; Nama: `struk_pesanan`; Bahasa: **Indonesian (id)**
- Header: **Document** (contoh: unggah file `out.pdf` contoh struk)
- Body (tepat dua variabel, singkat saja):

```
Struk pesanan {{2}} atas nama {{1}} - Nana Crunch
```
`{{1}}` diisi nama pelanggan, `{{2}}` nomor invoice, dokumen header diisi PDF struk asli. Tunggu status template **Approved** (biasanya beberapa menit sampai 24 jam).

## 5. Isi `.env`
Salin `.env.example` menjadi `.env` (satu folder dengan `index.php`) lalu isi `WA_PHONE_NUMBER_ID`, `WA_ACCESS_TOKEN`, `WA_TEMPLATE_NAME`, `WA_TEMPLATE_LANG`. File `.env` dilindungi `.htaccess` dan tidak ikut git. Jangan membagikannya.

Pada XAMPP, pastikan `extension=curl` aktif di `php.ini` (dan `extension=mbstring` bila tersedia), lalu restart Apache. Jika muncul error sertifikat SSL, isi `WA_CA_BUNDLE` (mis. `C:\xampp\apache\bin\curl-ca-bundle.crt`).

Uji cepat tanpa template: `WA_USE_TEMPLATE=false`. Pesan bebas hanya sampai bila nomor penerima sudah mengirim chat ke nomor bisnis dalam 24 jam terakhir.

## 6. Webhook status terkirim/dibaca (opsional)
Di **WhatsApp > Configuration** isi Callback URL `https://DOMAIN-ANDA/wa/webhook` dan Verify token yang sama dengan `WA_WEBHOOK_VERIFY_TOKEN`; subscribe ke field `messages`. Isi `WA_APP_SECRET` (App Secret) agar tanda tangan webhook diverifikasi. Untuk uji lokal, gunakan tunnel HTTPS seperti ngrok.

## 7. Cara menguji sampai struk diterima
1. Pesan sebagai pelanggan (atau tanpa login) dengan **nomor WhatsApp Anda** (format 08xx atau 628xx).
2. Begitu pesanan berhasil dibuat, PDF struk otomatis terkirim ke WhatsApp tersebut (tanpa teks panjang) dan halaman sukses menampilkan "Struk pesanan sudah dikirim".
3. Buka detail pesanan di admin: status **Terkirim**, riwayat tercatat. Ubah status ke Diproses / Siap Diambil / Selesai: struk tidak dikirim lagi (satu kali per pesanan).
4. Jika pengiriman gagal, pesanan tetap tersimpan.
5. Uji gagal: kosongkan token sementara, buat pesanan lain, lihat pesan kegagalan, perbaiki `.env`, tekan **Kirim Ulang Struk**.

## 8. Kode galat umum
| Kode | Arti | Solusi |
|---|---|---|
| 190 / 102 | Token salah atau kedaluwarsa | Buat token baru, isi `WA_ACCESS_TOKEN` |
| 131030 | Nomor belum jadi penerima uji | Tambahkan di API Setup, atau pakai akun produksi |
| 131047 | Lewat 24 jam, butuh template | `WA_USE_TEMPLATE=true` |
| 132001 / 132000 | Template tidak ada / parameter beda | Cek nama, bahasa, dan jumlah variabel (2) |
| 131026 | Nomor tidak memakai WhatsApp | Periksa nomor pelanggan |
| CURL_60 | Sertifikat SSL XAMPP | Isi `WA_CA_BUNDLE` |

## 9. Cetak manual dan PDF
- **Cetak Struk** (kartu Struk WhatsApp) membuka struk thermal bawaan (`pos/cetak_struk`, 58/80 mm) yang sudah ada sebelumnya.
- **Unduh PDF** mengunduh struk PDF lebar 80 mm yang sama dengan yang dikirim ke WhatsApp.
- Tombol **Cetak Kwitansi** dan **Cetak Transaksi** di halaman pesanan pelanggan tidak diubah.

## 10. Catatan keamanan
- Token hanya di `.env`; tidak ada di kode, database, atau log. `.htaccess` memblokir akses web ke `.env`.
- Nomor tujuan selalu dari baris pesanan yang sedang diproses, divalidasi (format Indonesia 62xxxxxxxxxx).
- Pastikan pelanggan setuju menerima pesan WhatsApp dari toko (kebijakan opt-in Meta); tambahkan pernyataan di form pemesanan bila perlu.
