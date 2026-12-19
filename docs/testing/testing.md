# Testing
1. Fungsional<br>
    | Area | Skenario | Hasil |
    | - | - | - |
    | Pencarian Kota | Mencoba semua kota | Isi hotelnya sesuai dengan kotanya |
    | Pencarian Kota | Tidak memilih | Tidak bisa memencet tombol `Ayo cari` |
    | Pencarian Kota | Memilih kota yang tidak ada hotelnya | Tidak ada daftar hotel |
    | Hotel dan Kamar | Melihat kamar | Daftar kamar ditampilkan, baik yang tersedia maupun terisi |
    | Hotel dan Kamar | Memilih tanggal Check-In dan lama menginap | Jumlah kamar diupdate sesuai tanggal dan lama menginapnya |
    | Hotel dan Kamar | Memesan kamar yang statusnya `Terisi` | Tidak bisa dipesan |
    | Hotel dan Kamar | Memesan kamar | Sisa kuota kamar terupdate walaupun status pesanan masih pending |
    | Registrasi | Data valid | Berhasil mendaftar akun |
    | Registrasi | Email duplikat | Email sudah terdaftar tidak bisa didaftarkan lagi |
    | Registrasi | Format email salah | Diminta untuk merubah dan menambahkan @ di emailnya |
    | Registrasi | Kolom kosong | Diminta untuk mengisi kolom |
    | Login dan Logout | Data valid | Berhasil masuk ke akunnya |
    | Login dan Logout | Email tidak terdaftar | Menampilkan notif `Email tidak terdaftar!` |
    | Login dan Logout | Password salah | Menampilkan notif `Password salah!` |
    | Login dan Logout | Refresh halaman setelah berhasil login | Tidak terlogout |
    | Booking | Belum login | Tidak bisa memesan dan lanjut ke halaman login, lalu setelah login kembali ke halaman kamar |
    | Booking | Memesan kamar melebihi sisa kamar | Jumlah kamar tidak bisa melebihi sisa kamar |
    | Booking | Memesan kamar di tanggal yang sama sampai penuh | Kuota kamar menjadi `Penuh di tanggal ini` |
    | Booking | Check-In di tanggal Check-Out pesanan lain | Tetap bisa dipesan |
    | Pesanan Saya | Pergi ke halaman `Pesanan Saya` | Menampilkan semua daftar pesanan kita (`pending`, `confirmed`, `cancelled`)  |
    | Admin | CRUD | Bisa membuat, membaca, menambah, dan menghapus data |
    | Admin | Mengupload gambar yang formatnya bukan gambar | Menampilkan peringatan `Format harus jpg, jpeg, png, atau webp.1` |
    | Admin | Mengupload gambar yang sizenya lebih dari 2MB | Menampilkan peringatan `Ukuran maksimal 2MB` |
    | Admin | Mengubah status booking | Bisa mengubah statusnya menjadi `pending`, `confirmed`, dan `cancelled` |
    | Admin | role `user` memakai perintah role `admin` |  |
    | Offline | Memilih kota | Sistem dapat membuka kota yang sudah dikunjungi saat masih online |
    | Offline | Memilih kota yang belum dikunjungi saat masih online | Sistem memberikan peringatan `Offline. Coba lagi saat koneksi tersedia` |
    | Offline | Memilih hotel | Sistem dapat membuka hotel yang sudah dikunjungi saat masih online |
    | Offline | Memilih hotel yang belum dikunjungi saat masih online | Sistem memberikan peringatan `Offline. Coba lagi saat koneksi tersedia` |
    | Offline | Memesan kamar | Tidak dapat memesan kamar dalam keadaan offline |
    | Semua Halaman | Refresh | Selalu kembali ke home |
    | Semua Halaman (FIXED) | Refresh | Tetap dihalaman saat refresh |