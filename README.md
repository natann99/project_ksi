DOKUMENTASI
SISTEM AUTENTIKASI

Fitur yang Diimplementasikan
•	Login — Autentikasi pengguna dengan sesi terenkripsi

•	Penyimpanan Password dalam Format Hash — Menggunakan algoritma Bcrypt

•	Registrasi — Pendaftaran akun baru dengan konfirmasi password

•	Konfirmasi Registrasi — Verifikasi email menggunakan Laravel Log

•	Password Reset — Pemulihan password melalui token yang dikirim via log

Teknologi yang Digunakan
<img width="784" height="298" alt="image" src="https://github.com/user-attachments/assets/bcc7e196-c829-4e20-8b3e-19b2340ecd7c" />


1. Registrasi

Fitur Registrasi memungkinkan pengguna baru untuk membuat akun pada aplikasi. Pengguna diwajibkan mengisi data nama lengkap, alamat email, password, dan konfirmasi password sebelum akun dapat dibuat.

<img width="775" height="297" alt="image" src="https://github.com/user-attachments/assets/8695b144-20a6-4308-bad6-43376b30ca6d" />

Tampilan Halaman Registrasi
<img width="843" height="701" alt="image" src="https://github.com/user-attachments/assets/58dbb8be-7ecb-40c7-87be-06e63fb12dae" />

2. Konfirmasi Registrasi

Konfirmasi Registrasi terdiri dari dua tahap: konfirmasi password saat mengisi form registrasi, dan verifikasi email melalui link yang tersedia di Laravel Log.

2a — Konfirmasi Password
Pada form registrasi, pengguna wajib mengisi field Password dan Konfirmasi Password. Sistem secara otomatis memastikan kedua nilai tersebut identik sebelum akun dapat dibuat. Jika tidak cocok, sistem menampilkan pesan kesalahan.
<img width="998" height="717" alt="image" src="https://github.com/user-attachments/assets/f7967fde-c543-4a62-bf54-1c9675216808" />

2b — Verifikasi Email via Laravel Log
Setelah berhasil mendaftar, sistem mengirimkan link verifikasi yang tercatat di file log Laravel (storage/logs/laravel.log). Pengguna menyalin link tersebut dan membukanya di browser untuk mengaktifkan akun.

<img width="760" height="198" alt="image" src="https://github.com/user-attachments/assets/d3741c4d-87e9-4210-be93-356ef224e2f9" />

Tampilan Halaman Konfirmasi Registrasi
<img width="939" height="477" alt="image" src="https://github.com/user-attachments/assets/0c4a7e01-2b5a-4df9-b241-bc1d19a07249" />

<img width="1054" height="479" alt="image" src="https://github.com/user-attachments/assets/e6aef57a-ab32-4d7f-b989-b075f70d47e7" />

<img width="721" height="517" alt="image" src="https://github.com/user-attachments/assets/c95d673e-dbe5-4c2a-ab53-b681b2b2a2e0" />

3. Penyimpanan Password dalam Format Hash

Password pengguna tidak pernah disimpan dalam bentuk teks biasa di database. Laravel secara otomatis mengenkripsi password menggunakan algoritma Bcrypt setiap kali akun dibuat atau password diperbarui.

Cara Kerja
•	Pengguna memasukkan password saat registrasi atau reset password

•	Laravel secara otomatis mengubah password menjadi format hash Bcrypt sebelum menyimpan ke database

•	Hash bersifat satu arah — tidak dapat dikembalikan ke bentuk aslinya

•	Saat login, sistem membandingkan password input dengan hash yang tersimpan, bukan mendekripsinya

Tampilan di Database
<img width="1428" height="138" alt="image" src="https://github.com/user-attachments/assets/41de7536-9d4b-4cfe-a96e-af0966196393" />


4. Login

Fitur Login memungkinkan pengguna yang sudah terdaftar dan terverifikasi untuk masuk ke dalam aplikasi menggunakan email dan password mereka. Sistem dilengkapi proteksi terhadap percobaan login berulang (rate limiting).

<img width="789" height="313" alt="image" src="https://github.com/user-attachments/assets/4094b33d-41da-409e-9e48-b5b11d4f676d" />

<img width="1133" height="605" alt="image" src="https://github.com/user-attachments/assets/d89729c9-3d37-4575-bfa3-74a0b96c5c35" />

<img width="1919" height="691" alt="image" src="https://github.com/user-attachments/assets/01aa1f50-d95a-4371-a73d-b8749e789e52" />


5. Password Reset

Fitur Password Reset memungkinkan pengguna yang lupa password untuk mengatur ulang password mereka. Link reset dikirim melalui Laravel Log dan dapat digunakan langsung di browser.

Halaman Forgot Password — /forgot-password
<img width="801" height="388" alt="image" src="https://github.com/user-attachments/assets/1976c196-933a-497d-b400-b6ded1062662" />

<img width="911" height="503" alt="image" src="https://github.com/user-attachments/assets/9da6063d-526b-4043-8815-c369dbdbc501" />

<img width="1007" height="571" alt="image" src="https://github.com/user-attachments/assets/7176e828-d963-4280-a6ba-480189ea7053" />


Isi file laravel.log yang berisi link reset password
<img width="1066" height="534" alt="image" src="https://github.com/user-attachments/assets/4905ccba-1cc9-4c08-a1a4-31d5f4f1e070" />

<img width="875" height="626" alt="image" src="https://github.com/user-attachments/assets/4780eb48-3364-4223-913c-76586aafbfa7" />


Pesan sukses setelah password berhasil diperbarui
<img width="989" height="630" alt="image" src="https://github.com/user-attachments/assets/8c420c8a-b7d0-4e56-8f3d-49fb07523da1" />















