# Lab9Web — Aplikasi PHP Modular & CRUD Pengguna

## Identitas Mahasiswa
* **Nama:** Nabila Lutfia Sari
* **NIM:** 312510040
* **Program Studi:** Teknik Informatika
* **Universitas:** Universitas Pelita Bangsa

---

## 1. Tujuan Project
Project **Lab9Web** dibuat untuk menerapkan konsep pemrograman web modular menggunakan PHP dengan memisahkan *router* terpusat (`index.php`), konfigurasi (`config/`), fungsi bantu (`helpers/`), *template* tampilan (`views/`), *asset* (`assets/`), dan modul fitur (`modules/user/`), serta mengimplementasikan operasi CRUD (`Create`, `Read`, `Update`, `Delete`) dan penanganan halaman `404`.

## 2. Kebutuhan Perangkat
* **Sistem Operasi:** Windows / Linux / macOS
* **Web Server & Database:** XAMPP (Apache + PHP + MySQL/MariaDB dengan ekstensi PDO)
* **Editor & Tools:** Visual Studio Code, Git, dan Web Browser

## 3. Cara Menjalankan Aplikasi
1. Buat *repository* bernama `Lab9Web` dan letakkan seluruh file project di folder web server lokal (misalnya `htdocs/Lab9Web`).
2. Jalankan layanan **Apache** dan **MySQL** melalui XAMPP Control Panel.
3. Buat database serta tabel pengguna di MySQL / phpMyAdmin sesuai pengaturan di `config/database.php`.
4. Buka browser dan akses aplikasi melalui:
   * `http://localhost/Lab9Web/index.php` (halaman utama / *dashboard*)
   * `http://localhost/Lab9Web/index.php?page=user/list` (halaman data pengguna)

## 4. Struktur Direktori
```text
Lab9Web/
├── assets/
│   └── style.css             # Styling layout, navigasi, tombol, dan tabel
├── config/
│   └── database.php          # Koneksi database (MySQL / PDO)
├── helpers/
│   └── functions.php         # Fungsi bantu aplikasi
├── modules/
│   └── user/
│       ├── list.php          # Menampilkan daftar pengguna (Read)
│       ├── add.php           # Form dan proses tambah pengguna (Create)
│       ├── edit.php          # Form dan proses ubah pengguna (Update)
│       └── delete.php        # Proses hapus pengguna (Delete)
├── views/
│   ├── 404.php               # Halaman 404 - Halaman Tidak Ditemukan
│   ├── dashboard.php         # Halaman utama / dashboard
│   ├── header.php            # Template bagian atas dan menu navigasi
│   └── footer.php            # Template bagian bawah / footer
├── home.php                  # Konten halaman Home
├── profil.php                # Konten halaman Profil
├── kontak.php                # Konten halaman Kontak
├── pesan.php                 # File tambahan terkait pesan (jika digunakan)
├── index.php                 # Router utama pengatur rute, layout, dan konten
└── README.md                 # Dokumentasi project Lab9Web
```
---

## 5. Daftar Rute

| Nilai `?page=` | File Tujuan | Keterangan |
| :--- | :--- | :--- |
| *(kosong / default)* / `dashboard` | `views/dashboard.php` | Halaman utama / sambutan aplikasi |
| `home` | `home.php` | Halaman konten Home |
| `profil` | `profil.php` | Halaman konten Profil |
| `kontak` | `kontak.php` | Halaman konten Kontak |
| `user/list` | `modules/user/list.php` | Daftar data pengguna (`Read`) |
| `user/add` | `modules/user/add.php` | Tambah data pengguna (`Create`) |
| `user/edit` | `modules/user/edit.php` | Ubah data pengguna (`Update`) |
| `user/delete` | `modules/user/delete.php` | Hapus data pengguna (`Delete`) |
| Rute tidak terdaftar (contoh: `ngasal`) | `views/404.php` | Halaman 404 Not Found |

## 6. Langkah Praktikum

1. Menyiapkan struktur folder `assets`, `config`, `helpers`, `modules/user`, dan `views` beserta file `index.php`, `home.php`, `profil.php`, `kontak.php`, `pesan.php`, dan `README.md`.
2. Mengonfigurasi koneksi database pada `config/database.php` dan membuat fungsi bantu pada `helpers/functions.php`.
3. Membuat template layout (`views/header.php` dan `views/footer.php`), halaman `views/dashboard.php`, halaman `views/404.php`, serta *styling* di `assets/style.css`.
4. Membangun *router* terpusat di `index.php` menggunakan *whitelist* rute (`$routes`) dan penanganan rute tidak valid ke halaman `404`.
5. Mengimplementasikan fitur CRUD data pengguna pada `modules/user/list.php`, `add.php`, `edit.php`, dan `delete.php`.
6. Menguji seluruh rute, tampilan CSS, halaman `404`, serta alur tambah, edit, dan hapus data pengguna.

## 7. Dokumentasi Hasil Praktikum (Screenshot)

### 1. Struktur Direktori Project (`Lab9Web`)

<img width="112" height="311" alt="Screenshot 2026-11-29 114232" src="https://github.com/user-attachments/assets/09761597-dbf6-43d4-b501-412d5d94263d" />

* **Penjelasan:** Menampilkan susunan folder modular `assets`, `config`, `helpers`, `modules/user`, dan `views` beserta file `index.php`, `home.php`, `profil.php`, `kontak.php`, dan `README.md` di dalam *repository* `Lab9Web`.

### 2. Template Layout (`header.php` & `footer.php`) dan `assets/style.css`

<img width="644" height="366" alt="Screenshot 2026-11-28 154548" src="https://github.com/user-attachments/assets/232bac0e-fe58-41ff-ba20-e811331777dc" />
<br>
<img width="641" height="355" alt="Screenshot 2026-11-28 154721" src="https://github.com/user-attachments/assets/cd912633-e988-4117-9862-1c545bf9b1c3" />
<br>
<img width="644" height="351" alt="Screenshot 2026-11-28 154733" src="https://github.com/user-attachments/assets/6ef7331a-92c4-4dd9-b2ef-c45a2452c286" />

* **Penjelasan:** Menunjukkan pemisahan bagian *header*, menu navigasi, dan *footer* ke folder `views/` serta pengaturan tampilan pada `assets/style.css` agar konsisten di seluruh halaman.

### 3. Fungsi Bantu (`helpers/functions.php`) dan Koneksi Database (`config/database.php`)

<img width="497" height="256" alt="Screenshot 2026-11-28 160335" src="https://github.com/user-attachments/assets/015bd238-e453-4522-b64b-486906ef4365" />
<br>
<img width="643" height="362" alt="Screenshot 2026-11-28 160346" src="https://github.com/user-attachments/assets/a82436ee-7e24-4cfe-a79d-adfdfc1c05dc" />
<br>
<img width="634" height="351" alt="Screenshot 2026-11-28 160358" src="https://github.com/user-attachments/assets/a84c45bc-538e-4ea3-839c-12dbcc4fa5b0" />
<br>
<img width="641" height="364" alt="Screenshot 2026-11-28 160408" src="https://github.com/user-attachments/assets/4e6084fc-4c69-4fee-b711-3ec644915c00" />

* **Penjelasan:** Menunjukkan konfigurasi koneksi database dan fungsi-fungsi bantu dipisahkan agar mudah dipakai ulang di berbagai modul tanpa duplikasi kode.

### 4. Routing Utama (`index.php`)

<img width="647" height="346" alt="Screenshot 2026-11-29 115231" src="https://github.com/user-attachments/assets/face9f8a-9e96-44f0-ac48-db0035f70d26" />

* **Penjelasan:** Menunjukkan `index.php` sebagai *front controller* / *router* terpusat yang memvalidasi parameter `?page=` menggunakan daftar rute (`$routes`), memuat *layout*, serta mengarahkan rute tidak valid ke halaman `404`.

### 5. Halaman Utama / Dashboard (`index.php`)

<img width="635" height="363" alt="Screenshot 2026-11-28 173651" src="https://github.com/user-attachments/assets/04478406-8e3e-43f0-b533-9fd1a434ef71" />

* **Penjelasan:** Membuktikan akses awal ke `http://localhost/Lab9Web/index.php` menampilkan halaman *dashboard* (*"Selamat Datang di Aplikasi PHP Modular"*) lengkap dengan *header*, navigasi, dan *footer*.

### 6. Halaman Error 404 (`?page=ngasal`)

<img width="651" height="361" alt="Screenshot 2026-11-28 173746" src="https://github.com/user-attachments/assets/c792fe27-6c71-4de0-b083-e699bdca4a18" />

* **Penjelasan:** Membuktikan rute yang tidak terdaftar pada `$routes` dialihkan ke `views/404.php` (*"404 - Halaman Tidak Ditemukan"*) dengan *layout* aplikasi yang tetap rapi.

### 7. Hasil Pengujian CRUD Data Pengguna (`user/list`, `add`, `edit`, `delete`)

<img width="647" height="360" alt="Screenshot 2026-11-28 165639" src="https://github.com/user-attachments/assets/455b1846-1999-441b-816b-c2bb1e549888" />
<br>
<img width="646" height="370" alt="Screenshot 2026-11-28 165742" src="https://github.com/user-attachments/assets/baac1115-4f12-43f2-9a88-797d0981b096" />
<br>
<img width="643" height="397" alt="Screenshot 2026-11-28 165758" src="https://github.com/user-attachments/assets/4b2fb82f-d43c-4093-abc7-a5e53a07bb22" />
<br>
<img width="649" height="374" alt="Screenshot 2026-11-28 165830" src="https://github.com/user-attachments/assets/426f1bca-374c-4346-8e51-841f7f739a73" />
<br>
<img width="647" height="400" alt="Screenshot 2026-11-28 165840" src="https://github.com/user-attachments/assets/562b0cf9-33a4-4c33-af78-5fc1a17cd3d8" />
<br>
<img width="662" height="433" alt="Screenshot 2026-11-28 165855" src="https://github.com/user-attachments/assets/16da4ab9-9aab-4340-a90e-cf4eba397a06" />
<br>
<img width="637" height="364" alt="Screenshot 2026-11-28 165905" src="https://github.com/user-attachments/assets/bf0e3a65-f7b6-4e9d-b6d6-702cf7b9538a" />
<br>
<img width="650" height="378" alt="Screenshot 2026-11-28 171147" src="https://github.com/user-attachments/assets/f511879c-bb52-45e7-8845-033f11c543f0" />

* **Penjelasan:** Menampilkan halaman **Data Pengguna** (`?page=user/list`) beserta hasil pengujian tambah (`user/add`), ubah (`user/edit`), dan hapus (`user/delete`) data pengguna yang terhubung dengan database.

## 8. Kendala dan Cara Mengatasinya

* **Rute halaman belum terdaftar di `$routes`:** Saat mengakses rute tertentu, halaman sempat belum mengarah ke file tujuan karena belum masuk ke daftar `$routes` di `index.php`. *Solusinya:* menambahkan *key* rute dan *path* file tujuannya ke array `$routes`.
* **Validasi rute yang tidak dikenal:** Mencegah *error* atau pemuatan file sembarangan ketika parameter `?page=` diisi nilai yang tidak terdaftar. *Solusinya:* menggunakan *whitelist* rute pada array `$routes` dan mengarahkan input tidak valid ke `views/404.php`.
* **Konsistensi tampilan lintas halaman:** Menjaga agar *header*, navigasi, *footer*, dan *styling* tabel/konten tampil seragam di seluruh halaman. *Solusinya:* memusatkan kerangka tampilan lewat `views/header.php`, `views/footer.php`, dan `assets/style.css`.

## 9. Pertanyaan dan Jawaban Modul

### 1. Jelaskan pengertian modularisasi program dan minimal tiga manfaatnya.
Modularisasi program adalah pendekatan menyusun kode aplikasi menjadi bagian atau modul yang terpisah berdasarkan tugas/tanggung jawabnya agar lebih terkelola. Manfaat utamanya:
* **Mudah dirawat dan di-debug:** Perubahan atau perbaikan *bug* pada satu bagian tidak mengganggu bagian lainnya.
* **Dapat digunakan kembali (*reusable*):** Komponen umum seperti *header*, *footer*, koneksi database, dan *helper* cukup dibuat sekali lalu dipakai di berbagai halaman.
* **Lebih terstruktur dan mudah dikembangkan:** Penambahan fitur baru atau pembagian tugas menjadi lebih jelas.

### 2. Apa perbedaan `include` dan `require` ketika file yang dipanggil tidak ditemukan?
* **`include`:** Menghasilkan *warning* jika file tidak ditemukan, namun eksekusi skrip di bawahnya tetap dilanjutkan.
* **`require`:** Menghasilkan *fatal error* jika file tidak ditemukan dan langsung menghentikan eksekusi skrip.

### 3. Mengapa `require_once` sesuai digunakan untuk memuat konfigurasi database?
Karena `require_once` memastikan file konfigurasi database wajib ada (jika tidak ada langsung memunculkan *fatal error* agar aplikasi tidak berjalan tanpa koneksi) sekaligus mencegah file dimuat berulang kali dalam satu siklus *request* yang dapat memicu duplikasi koneksi, variabel, atau fungsi.

### 4. Jelaskan perbedaan parameter, argumen, dan nilai `return` pada `function`.
* **Parameter:** Variabel penampung pada definisi/deklarasi fungsi untuk menerima input.
* **Argumen:** Nilai aktual yang dikirimkan ke fungsi saat fungsi tersebut dipanggil.
* **Nilai `return`:** Nilai hasil proses yang dikembalikan oleh fungsi ke pemanggilnya menggunakan pernyataan `return`.

### 5. Mengapa `header` dan `footer` sebaiknya dipisahkan dari konten halaman?
Untuk menghindari duplikasi kode bagian atas dan bawah di setiap file halaman, menjaga konsistensi navigasi serta tata letak, dan memudahkan perubahan cukup di satu file.

### 6. Apa fungsi `index.php` pada pola *routing* yang dipraktikkan?
Sebagai pintu masuk utama (*router* / *front controller*) yang memuat konfigurasi dan *helper*, membaca parameter `$_GET['page']`, mencocokkannya dengan daftar rute (`$routes`), mengarahkan ke halaman `404` bila rute tidak ditemukan, serta menggabungkan *header*, file konten, dan *footer*.

### 7. Mengapa *router* sebaiknya menggunakan *whitelist* rute?
Agar hanya rute yang memang diizinkan dan terdaftar pada `$routes` yang dapat diakses, sehingga rute tidak terdaftar atau tidak sah langsung ditolak/diarahkan ke halaman `404`.

### 8. Apa risiko jika input `page` langsung digabungkan menjadi path file yang di-`require`?
Dapat menimbulkan celah keamanan *Local File Inclusion* (*LFI*) atau *path traversal* (misalnya penyisipan `../` untuk mengakses file lain di server) serta *error* jika file tujuan tidak tersedia.

### 9. Apa fungsi aturan `RewriteCond` dan `RewriteRule` pada `.htaccess`?
* **`RewriteCond`:** Menentukan syarat atau kondisi tertentu sebelum aturan penulisan ulang URL dijalankan (misalnya memeriksa apakah bukan file atau direktori fisik yang ada).
* **`RewriteRule`:** Menentukan pola pencocokan dan aturan pengalihan/penulisan ulang URL (misalnya mengarahkan URL ke `index.php`).

### 10. Sebutkan bagian aplikasi CRUD yang paling tepat dipindahkan ke `config`, `views`, `helpers`, dan `modules`.
* **`config`:** Konfigurasi dan koneksi database (`config/database.php`).
* **`views`:** Template layout (`header.php`, `footer.php`), `dashboard.php`, `404.php`, serta tampilan form dan tabel.
* **`helpers`:** Fungsi bantu umum seperti sanitasi *output*, *redirect*, atau format data (`helpers/functions.php`).
* **`modules`:** Logika dan alur CRUD fitur spesifik seperti `modules/user/` (`list.php`, `add.php`, `edit.php`, `delete.php`).
---
