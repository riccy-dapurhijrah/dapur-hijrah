SISTEM INFORMASI PENCATATAN PESANAN KASIR -> DAPUR (Cafe Dapur Hijrah)

CARA PASANG (XAMPP)
1. Pasang XAMPP, lalu buka XAMPP Control Panel dan Start "Apache" dan "MySQL".
2. Salin folder "dapur_hijrah" ke  C:\xampp\htdocs\
3. Buka di browser:  http://localhost/dapur_hijrah/install.php
   (membuat database, tabel, akun, dan menu contoh. Cukup sekali.)
4. Hapus file install.php setelah berhasil.
5. Buka  http://localhost/dapur_hijrah/  lalu login.

AKUN CONTOH (ganti password setelah uji coba)
  kasir   / kasir123    -> input pesanan
  dapur   / dapur123    -> lihat pesanan dan ubah status
  pemilik / pemilik123  -> riwayat pesanan

DIPAKAI DARI HP (satu WiFi)
1. Di laptop, buka CMD, ketik: ipconfig  -> catat "IPv4 Address", misal 192.168.1.10
2. Di HP kasir / dapur, buka:  http://192.168.1.10/dapur_hijrah/
   (jika tidak bisa dibuka, izinkan Apache di Windows Firewall.)

ALUR
Kasir input pesanan -> muncul di halaman Dapur (otomatis tiap 7 detik)
-> Dapur klik "Mulai proses" -> "Tandai selesai".
Halaman Riwayat mencatat waktu masuk dan lama sampai selesai (bahan uji efektivitas).

CATATAN
- Menu di install.php hanya CONTOH. Ubah nama/harga lewat phpMyAdmin (tabel "menu").
- Menu dengan kolom tersedia = 0 tampil "HABIS" dan tidak bisa dipesan.
  (Pengelolaan menu lewat halaman khusus adalah produk ke-2 / Judul 3.)
- Jika password MySQL root kamu tidak kosong, ubah di config.php.
