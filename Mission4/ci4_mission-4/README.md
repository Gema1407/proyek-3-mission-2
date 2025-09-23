Tentu, ini adalah draf `README.md` yang bisa Anda gunakan untuk proyek GitHub Anda, sesuai dengan semua fitur yang telah kita bangun.

Anda bisa menyalin dan menempelkan teks di bawah ini ke dalam file `README.md` di proyek Anda.

---
# Sistem Informasi Akademik Sederhana

Proyek ini adalah implementasi sistem informasi akademik sederhana yang dibangun menggunakan CodeIgniter 4. Aplikasi ini berfokus pada interaktivitas antarmuka pengguna (UI) modern dengan memanfaatkan JavaScript untuk manipulasi DOM dan komunikasi dengan server tanpa perlu me-refresh halaman (AJAX).

## ✨ Fitur Utama

### Umum
* **Autentikasi & Otorisasi:** Sistem login berbasis *session* dengan dua level hak akses: **Admin** dan **Mahasiswa**.
* **Proteksi Halaman:** Menggunakan **Filter (Middleware)** untuk melindungi halaman-halaman dasbor agar tidak bisa diakses tanpa login dan hak akses yang sesuai.
* **Antarmuka Modern:** Desain responsif dengan tata letak *sidebar* dan notifikasi *non-blocking* yang hilang secara otomatis.

### Admin
* **Manajemen Mata Kuliah (Full CRUD):**
    * Menambah, melihat, mengedit (termasuk Kode MK), dan menghapus data mata kuliah.
    * Semua aksi (tambah & hapus) dilakukan secara instan **tanpa refresh halaman**.
* **Manajemen Mahasiswa (Full CRUD):**
    * Admin menjadi satu-satunya yang bisa mendaftarkan akun mahasiswa baru.
    * Melihat, mengedit (semua data termasuk password), dan menghapus data mahasiswa.
* **Validasi Interaktif:** Form dilengkapi dengan validasi *real-time* di sisi *client* (JavaScript) yang menampilkan pesan error dan border merah tanpa *reload*.
* **Konfirmasi Aksi:** Setiap aksi penghapusan memiliki *modal* (pop-up) konfirmasi yang informatif untuk mencegah kesalahan.

### Mahasiswa
* **Pengambilan Mata Kuliah (Enroll):**
    * Tampilan daftar mata kuliah dalam bentuk tabel dengan *checklist*.
    * Kalkulator SKS yang menghitung total SKS yang dipilih secara *real-time*.
    * Proses *enroll* dilakukan **tanpa refresh halaman** melalui konfirmasi *modal* yang merangkum mata kuliah pilihan.
* **Manajemen Mata Kuliah Pribadi:**
    * Halaman "Mata Kuliah Saya" untuk melihat semua mata kuliah yang sudah diambil.
    * Fitur untuk membatalkan mata kuliah yang sudah diambil, yang juga dieksekusi **tanpa refresh halaman**.

## 🛠️ Teknologi yang Digunakan

* **Backend:**
    * **Framework:** CodeIgniter 4
    * **Bahasa:** PHP

* **Frontend:**
    * **Styling:** Bootstrap 5
    * **Interaktivitas:** JavaScript (ES6+), DOM Manipulation, Fetch API (AJAX)

* **Database:**
    * MySQL (dikelola melalui phpMyAdmin)

* **Lingkungan Pengembangan:**
    * XAMPP (Apache Web Server)
    * CodeIgniter's Local Development Server