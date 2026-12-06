# Mata uang tampilan tur

Pemilih mata uang di navigasi menawarkan IDR, USD, dan AUD. Situs menyimpan
pilihan di browser dan memakainya untuk menampilkan estimasi harga katalog,
promo, dan hasil ketersediaan. Ringkasan review menampilkan total IDR bersama
estimasi mata uang yang dipilih. Simbol `≈` menandai nilai konversi.

Harga dasar, diskon, validasi, booking, dan notifikasi tetap menggunakan IDR
sesuai alur Tour Package V2. Konversi mengambil nominal hasil perhitungan
Laravel dan hanya memformatnya di browser.

## Sumber kurs dan pemeliharaan

- Laravel menyediakan kurs referensi harian melalui `/tour-display-rates`
  dan `/id/tour-display-rates`.
  Kurs per IDR diperoleh dengan membagi kurs masing-masing mata uang terhadap
  EUR dengan kurs IDR terhadap EUR. [Kurs referensi ECB](https://www.ecb.europa.eu/stats/policy_and_exchange_rates/euro_reference_exchange_rates/html/index.en.html)
- Permintaan pertama yang perlu memperbarui kurs melakukan pengambilan. Cache
  Laravel menahan pembaruan berikutnya selama enam jam setelah berhasil, atau
  lima menit setelah gagal. Data referensi dapat dipakai hingga tujuh hari dari
  tanggal publikasi. Saat cache valid habis, situs menampilkan IDR.
- Daftar kode dan simbol ada di `config/tour.php`. Pemformatan konversi ada
  di `resources/js/tour-display-currency.js`. Gunakan komponen
  `tour-price` dengan nominal numerik IDR untuk tampilan harga Blade baru.
- Perubahan mengikuti proses build Vite dan deploy Laravel yang sudah
  berjalan. Hosting perlu akses HTTPS keluar menuju `www.ecb.europa.eu`
  dan cache Laravel yang persisten. Fitur memakai cache yang sudah ada,
  sehingga tidak memerlukan migration atau cron tambahan.

Setelah deploy, periksa tanggal `as_of` dari rute kurs dalam kedua bahasa.
Pilih USD lalu AUD di halaman tur, buka detail, cek ketersediaan, dan buka
review booking. Harga yang dikonversi harus mengikuti pilihan, dan total IDR
harus tetap terlihat di review. Jika menu melaporkan kurs tidak tersedia,
periksa respons `/tour-display-rates`, koneksi HTTPS dari hosting ke ECB, dan
konfigurasi cache Laravel. Gagal terhubung atau respons HTTP gagal tercatat di
log aplikasi. Pada Windows, PHP cURL memakai sertifikat tepercaya dari Windows
jika versi cURL mendukungnya.
