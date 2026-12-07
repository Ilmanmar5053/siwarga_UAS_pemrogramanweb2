# Naskah Voice Over (VO) & Panduan Rekam Suara
**Project:** Sistem Pengaduan Warga (SIWARGA) RT 009 / RW 006 — Perum Puri Delta Kiara  
**Mahasiswa:** ILMAN (NIM: `231091750030` | Kelas: `06SISE001`)  
**Dosen Pengampu:** Bapak Leo Sandy, S.Kom., M.Kom.  
**Durasi Video:** **5 menit 30 detik** (`1920x1080` 16:9 Landscape)

> **Tips Rekam VO:** Gunakan file subtitle `out/siwarga-demo-16x9.srt` atau baca langsung per blok waktu di bawah ini dengan tempo santai dan jelas.

---

### [00:00 – 00:25] Scene 1: Intro & Arsitektur Multi-User
> "Assalamualaikum warahmatullahi wabarakatuh. Perkenalkan saya **Ilman**, dengan NIM **231091750030**, dari kelas **06SISE001**.  
> Video ini merupakan demonstrasi tugas UAS mata kuliah **Pemrograman Web 2** dengan dosen pengampu **Bapak Leo Sandy, S.Kom., M.Kom.**  
> Pada kesempatan ini saya membangun aplikasi web **SIWARGA RT 009**, yaitu Sistem Pengaduan Warga berbasis **Laravel, Tailwind CSS, dan MySQL** dengan konsep **multi-user** yang memisahkan hak akses antara **Role Admin (Pengurus RT)** dan **Role Warga (Kepala Keluarga)**."

---

### [00:25 – 00:55] Scene 2: Halaman Awal (Landing Page)
> "Kita mulai dari halaman awal aplikasi. Objek penelitian pada sistem ini adalah lingkungan **Perum Puri Delta Kiara, RT 009 / RW 006, Kelurahan Kiara, Kecamatan Walantaka, Kota Serang, Banten**.  
> Di bagian tengah halaman terdapat ringkasan tiga alur utama sistem: mulai dari registrasi kepala keluarga, pengelolaan data anggota keluarga, hingga pengajuan dan pemantauan timeline pengaduan.  
> Di bagian bawahnya tersedia dua tombol aksi utama, yaitu **Masuk** bagi pengguna yang sudah memiliki akun dan **Daftar Warga** bagi kepala keluarga baru."

---

### [00:55 – 01:30] Scene 3: Registrasi Kepala Keluarga & Validasi
> "Jika warga belum memiliki akun, warga dapat memilih menu **Daftar Warga**.  
> Pada form registrasi ini, sistem meminta data **Nama Kepala Keluarga, NIK, Nomor Kartu Keluarga, Blok Rumah, Nomor HP, Email, dan Password**.  
> Seluruh inputan sudah dilengkapi validasi di sisi server menggunakan Laravel: **NIK dan Nomor KK wajib tepat 16 digit angka**, email harus unik, dan kolom wajib tidak boleh kosong. Setiap akun yang mendaftar melalui form ini otomatis mendapatkan **role Warga**."

---

### [01:30 – 02:10] Scene 4: Login & Dashboard Role Warga
> "Sekarang kita masuk menggunakan akun **Warga (Kepala Keluarga)** melalui halaman Login.  
> Setelah berhasil login, warga langsung diarahkan ke **Dashboard Warga RT 009**.  
> Di bagian atas terdapat empat kartu ringkasan status pengaduan milik warga tersebut, diikuti informasi profil Kepala Keluarga beserta jumlah anggota keluarga yang terdaftar.  
> Di bagian bawah, terdapat fitur unggulan berupa **Timeline Progres Pengaduan Terbaru**, sehingga warga bisa langsung membaca riwayat penanganan laporan secara berurutan tanpa harus membuka menu yang rumit."

---

### [02:10 – 02:55] Scene 5: CRUD Data Anggota Keluarga
> "Berikutnya kita masuk ke menu **Data Keluarga**. Menu ini khusus dimiliki oleh **Role Warga** untuk melakukan operasi **CRUD (Create, Read, Update, dan Delete)** terhadap data anggota keluarganya.  
> Tabel ini berelasi langsung dengan akun Kepala Keluarga yang sedang login, dan sudah dilindungi otorisasi sehingga warga tidak bisa mengedit atau menghapus data keluarga milik warga lain.  
> Saat klik **Tambah Anggota**, warga mengisi NIK 16 digit, Nama Lengkap, Hubungan Keluarga, Jenis Kelamin, Tanggal Lahir, dan Pekerjaan. Jika ada input yang tidak valid—misalnya NIK kurang dari 16 digit atau tanggal lahir melebihi hari ini—sistem akan menampilkan pesan error validasi dengan jelas."

---

### [02:55 – 03:35] Scene 6: Transaksi Pengaduan Baru & Filter Pencarian
> "Selanjutnya kita lihat menu **Pengaduan**. Pada halaman daftar pengaduan, warga bisa mencari laporan berdasarkan kode tiket, judul, atau lokasi kejadian, serta memfilter berdasarkan statusnya.  
> Untuk mengirim laporan baru, warga klik tombol **Buat Pengaduan Baru**, lalu mengisi Judul Pengaduan, Kategori, Lokasi Kejadian, Isi Laporan, serta dapat melampirkan Foto Bukti maksimal 2 megabyte.  
> Setelah dikirim, sistem otomatis membuatkan nomor tiket unik seperti `ADU-202612-001` dan mencatat langkah pertama pada timeline dengan status **Diajukan**."

---

### [03:35 – 04:05] Scene 7: Detail Pengaduan & Timeline Sisi Warga
> "Jika warga membuka **Detail Pengaduan**, tampil informasi lengkap laporan beserta **Timeline Progres Pengaduan** dari atas ke bawah—mulai dari status **Diajukan**, **Diproses RT**, hingga **Selesai**, lengkap dengan nama aktor dan catatan tindak lanjutnya.  
> Sebagai aturan bisnis, selama status laporan masih **Diajukan**, warga masih bisa mengedit atau membatalkan pengaduannya. Namun jika sudah diproses oleh pengurus RT, tombol edit dan hapus otomatis terkunci."

---

### [04:05 – 04:40] Scene 8: Sisi Role Admin (Pengurus RT 009)
> "Sekarang kita beralih ke sisi **Role Admin**, yaitu **Pengurus RT 009**.  
> Pada Dashboard Admin, pengurus RT dapat melihat statistik keseluruhan laporan dari seluruh warga, jumlah Kepala Keluarga terdaftar, dan total jiwa anggota keluarga.  
> Ketika Admin membuka salah satu detail pengaduan, di sebelah kanan muncul panel **Tindak Lanjut Pengurus RT**. Di sini Admin dapat mengubah status laporan menjadi *Diproses RT*, *Selesai*, atau *Ditolak*, serta wajib mengisi catatan tindak lanjut yang akan langsung tercatat di timeline warga."

---

### [04:40 – 05:08] Scene 9: Manajemen Data Warga & KK (Admin)
> "Selain mengelola pengaduan, **Role Admin** juga memiliki menu khusus **Data Warga & KK**.  
> Di halaman ini Pengurus RT dapat memantau daftar seluruh Kepala Keluarga yang terdaftar di RT 009 lengkap dengan pencarian berdasarkan nama, blok rumah, NIK, maupun Nomor KK.  
> Jika Admin mengklik **Detail KK**, sistem menampilkan data lengkap Kepala Keluarga beserta daftar seluruh anggota keluarga yang telah diinput oleh warga tersebut."

---

### [05:08 – 05:30] Scene 10: Penutup
> "Demikian demonstrasi aplikasi **SIWARGA RT 009 / RW 006** untuk tugas UAS Pemrograman Web 2.  
> Sistem ini telah memenuhi konsep **multi-user (Admin Pengurus RT & Warga)**, **autentikasi dan proteksi middleware**, **CRUD data anggota keluarga dan pengaduan**, serta **validasi input dan dashboard timeline**.  
> Terima kasih atas perhatiannya, khususnya kepada **Bapak Leo Sandy, S.Kom., M.Kom.** Wassalamualaikum warahmatullahi wabarakatuh."
