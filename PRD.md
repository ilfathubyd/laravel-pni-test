# PROJECT: INVENTORY CONTROL

Buatkan aplikasi web bernama **Inventory Control**, yaitu aplikasi manajemen inventaris dan monitoring stok barang gudang berbasis Laravel.

## 1. PROJECT OVERVIEW

Aplikasi ini bertujuan untuk membantu pengelolaan stok barang di gudang agar lebih terstruktur, akurat, dan mudah dimonitor.

Fokus utama aplikasi:
- Monitoring jumlah stok barang secara real-time.
- Pencatatan transaksi barang masuk dan barang keluar.
- Peringatan otomatis ketika stok barang mendekati atau mencapai batas minimum (stock threshold).
- Pengelolaan master data barang, kategori, dan supplier.
- Pencatatan riwayat transaksi dan audit log aktivitas pengguna.
- Pengaturan hak akses berdasarkan role pengguna.

Buat aplikasi dengan desain UI/UX yang sederhana, modern, bersih, profesional, dan mudah digunakan oleh pengguna gudang.

## 2. TECHNOLOGY STACK

Gunakan teknologi berikut:
- Backend: Laravel (versi stabil terbaru yang kompatibel dengan environment).
- Frontend: Blade Template + Tailwind CSS.
- Database: MySQL / MariaDB.
- JavaScript: Alpine.js jika diperlukan.
- Authentication: Laravel Authentication.
- Icon: Lucide Icons.
- Architecture: Laravel MVC dengan struktur kode yang rapi dan mudah dikembangkan.

Utamakan implementasi native Laravel. Hindari penggunaan framework frontend yang terlalu kompleks seperti React atau Vue.

## 3. USER ROLE & ACCESS CONTROL

Sediakan tiga role utama:

### A. Admin
Memiliki akses penuh terhadap sistem:
- Mengelola seluruh akun pengguna.
- Mengelola master barang.
- Mengelola kategori barang.
- Mengelola data supplier.
- Mengelola stok barang.
- Melihat dan mengelola seluruh transaksi.
- Melihat dashboard dan laporan.
- Melihat seluruh audit log.
- Mengatur stock threshold.

### B. Supervisor (SPV)
Bertugas melakukan pengawasan aktivitas inventory:
- Melihat dashboard monitoring stok.
- Melihat seluruh data barang.
- Melihat stok minimum dan notifikasi stok menipis.
- Memantau transaksi barang masuk dan keluar.
- Melakukan verifikasi atau persetujuan transaksi jika diperlukan.
- Melihat laporan stok.
- Melihat riwayat transaksi dan audit log.
- Tidak dapat mengelola akun Admin.

### C. Staff Lapangan
Bertugas melakukan pencatatan operasional gudang:
- Melihat daftar barang dan ketersediaan stok.
- Mencatat transaksi barang masuk.
- Mencatat transaksi barang keluar.
- Melihat riwayat transaksi miliknya.
- Melihat notifikasi stok menipis.
- Melihat data supplier untuk keperluan transaksi.
- Tidak dapat mengubah master data dan pengaturan sistem.

Terapkan middleware dan authorization policy agar setiap role hanya dapat mengakses fitur sesuai kewenangannya.

## 4. MASTER DATA MANAGEMENT

Buat fitur CRUD untuk master data berikut.

### A. Master Barang
Field:
- Kode barang (otomatis dan unik).
- Nama barang.
- Kategori barang.
- Deskripsi.
- Satuan (pcs, unit, box, kg, liter, dan lainnya).
- Stok saat ini.
- Minimum stock threshold.
- Lokasi penyimpanan / rak.
- Status barang (aktif/nonaktif).

Setiap barang memiliki threshold minimum yang dapat diatur secara individual.

### B. Master Kategori
Field:
- Nama kategori.
- Deskripsi.
- Status kategori.

### C. Master Supplier
Field:
- Nama supplier.
- Nama kontak.
- Nomor telepon.
- Email.
- Alamat.
- Catatan.
- Status supplier.

## 5. INVENTORY TRANSACTION

Buat sistem pencatatan transaksi stok dengan dua jenis transaksi utama.

### A. Barang Masuk (Stock In)
Field:
- Nomor transaksi otomatis.
- Tanggal transaksi.
- Barang.
- Supplier.
- Quantity masuk.
- Harga satuan (opsional).
- Catatan.
- Staff yang melakukan transaksi.

Setelah transaksi berhasil dicatat dan diproses, stok barang otomatis bertambah.

### B. Barang Keluar (Stock Out)
Field:
- Nomor transaksi otomatis.
- Tanggal transaksi.
- Barang.
- Quantity keluar.
- Tujuan / penerima barang.
- Keterangan.
- Staff yang melakukan transaksi.

Setelah transaksi berhasil dicatat dan diproses, stok barang otomatis berkurang.

Validasi:
- Quantity harus lebih dari nol.
- Stok tidak boleh menjadi negatif.
- Transaksi harus menggunakan database transaction agar perubahan stok dan pencatatan riwayat selalu konsisten.
- Transaksi yang sudah diproses tidak boleh dihapus langsung.
- Koreksi transaksi dilakukan melalui mekanisme pembatalan atau reversal yang tercatat di audit log.

## 6. STOCK THRESHOLD & LOW STOCK NOTIFICATION

Buat fitur monitoring stok minimum sebagai salah satu fitur utama.

Setiap barang memiliki nilai minimum stock threshold yang bisa diatur Admin.

Contoh:
- Barang A memiliki stok saat ini 20.
- Minimum threshold ditentukan sebesar 25.
- Sistem mendeteksi bahwa stok sudah berada di bawah batas minimum.
- Sistem menampilkan notifikasi LOW STOCK.

Gunakan algoritma:

IF current_stock <= minimum_stock:
    stock_status = LOW STOCK
ELSE:
    stock_status = NORMAL

Buat tiga status stok:
- NORMAL: stok berada di atas batas minimum.
- LOW STOCK: stok sama dengan atau di bawah batas minimum.
- OUT OF STOCK: stok mencapai 0.

Fitur notifikasi:
- Notifikasi pada dashboard.
- Badge status pada tabel master barang.
- Notification center.
- Notifikasi ketika transaksi barang keluar menyebabkan stok mencapai threshold.
- Tampilkan jumlah barang yang membutuhkan restock.

Hindari notifikasi berulang yang tidak diperlukan. Gunakan sistem notifikasi berbasis perubahan status stok, sehingga notifikasi baru dibuat ketika barang berpindah dari NORMAL menjadi LOW STOCK atau OUT OF STOCK.

## 7. DASHBOARD

Buat dashboard yang berbeda sesuai role pengguna.

Informasi utama dashboard:
- Total jenis barang.
- Total stok seluruh barang.
- Jumlah kategori.
- Jumlah supplier.
- Barang dengan stok normal.
- Barang dengan stok menipis.
- Barang habis.
- Transaksi barang masuk hari ini.
- Transaksi barang keluar hari ini.

Tambahkan komponen visual:
- Grafik transaksi barang masuk dan keluar.
- Daftar barang dengan stok terendah.
- Daftar transaksi terbaru.
- Daftar notifikasi stok minimum.

Dashboard harus informatif tetapi tidak terlalu ramai.

## 8. TRANSACTION HISTORY & AUDIT LOG

Buat dua pencatatan yang berbeda.

### Transaction History
Mencatat seluruh aktivitas pergerakan stok:
- Nomor transaksi.
- Jenis transaksi (IN/OUT).
- Nama barang.
- Quantity.
- Stok sebelum transaksi.
- Stok setelah transaksi.
- Tanggal dan waktu.
- Pengguna yang melakukan transaksi.
- Status transaksi.

### Audit Log
Mencatat aktivitas pengguna terhadap sistem:
- Login dan logout.
- Membuat data.
- Mengubah data.
- Menghapus atau menonaktifkan data.
- Mengubah threshold.
- Membuat transaksi.
- Membatalkan transaksi.
- Perubahan hak akses.

Simpan informasi:
- User.
- Aktivitas.
- Modul yang diakses.
- Data yang berubah.
- Nilai sebelum dan sesudah perubahan jika relevan.
- Timestamp.

Audit log tidak boleh dapat diedit atau dihapus oleh Staff maupun Supervisor.

## 9. REPORTING

Buat halaman laporan sederhana dengan filter:
- Rentang tanggal.
- Nama barang.
- Kategori.
- Jenis transaksi.
- Pengguna.

Tampilkan:
- Laporan stok saat ini.
- Laporan barang masuk.
- Laporan barang keluar.
- Laporan pergerakan stok.
- Laporan barang di bawah threshold.

Sediakan fitur export Excel dan PDF jika memungkinkan.

## 10. UI/UX DESIGN GUIDELINES

Gunakan konsep desain **Minimalist Professional Inventory Dashboard**.

Ketentuan desain:
- Layout dashboard modern dan bersih.
- Sidebar sederhana di sebelah kiri.
- Topbar berisi judul halaman, notifikasi, dan profil pengguna.
- Warna utama navy blue atau dark blue.
- Background putih atau light gray.
- Gunakan warna hijau untuk NORMAL.
- Gunakan warna oranye untuk LOW STOCK.
- Gunakan warna merah untuk OUT OF STOCK.
- Card statistik sederhana.
- Tabel data yang mudah dibaca.
- Form input sederhana dan tidak terlalu panjang.
- Modal konfirmasi untuk tindakan penting.
- Responsive untuk desktop, tablet, dan smartphone.
- Gunakan typography yang konsisten.
- Hindari gradient berlebihan, animasi berlebihan, dan dekorasi yang tidak diperlukan.

Navigasi sidebar:
1. Dashboard
2. Master Data
   - Data Barang
   - Kategori Barang
   - Supplier
3. Transaksi
   - Barang Masuk
   - Barang Keluar
   - Riwayat Transaksi
4. Monitoring Stok
5. Laporan
6. Audit Log
7. Manajemen Pengguna (khusus Admin)
8. Pengaturan
9. Logout

Pastikan menu ditampilkan secara dinamis sesuai role pengguna.

## 11. DATABASE DESIGN

Rancang database MySQL yang terstruktur dan memiliki relasi yang jelas.

Minimal tabel:
- users
- roles
- categories
- suppliers
- products
- stock_transactions
- stock_transaction_details (jika mendukung transaksi multi-item)
- stock_movements
- notifications
- audit_logs

Gunakan:
- Foreign key.
- Index untuk pencarian dan filter.
- Timestamp.
- Soft delete untuk master data yang relevan.
- Database transaction untuk perubahan stok.
- Decimal atau integer sesuai jenis satuan barang.

Pastikan stok tidak hanya disimpan sebagai angka yang dapat diedit sembarangan. Setiap perubahan stok wajib berasal dari transaksi yang tercatat.

## 12. DEVELOPMENT INSTRUCTIONS

Kerjakan aplikasi secara bertahap tetapi tetap menghasilkan aplikasi yang terintegrasi.

Urutan pengerjaan:
1. Setup project Laravel.
2. Buat migration dan relasi database.
3. Implementasi authentication.
4. Implementasi role-based access control.
5. Buat master data.
6. Implementasi transaksi barang masuk dan keluar.
7. Implementasi stock movement dan perhitungan stok.
8. Implementasi stock threshold dan notifikasi.
9. Buat dashboard.
10. Buat transaction history dan audit log.
11. Buat laporan.
12. Implementasi responsive UI dan validasi.

Buat kode yang:
- Mengikuti Laravel best practices.
- Menggunakan Form Request untuk validasi.
- Menggunakan Service Class untuk logika transaksi stok.
- Menggunakan database transaction dan row locking untuk mencegah race condition.
- Menggunakan middleware/policy untuk authorization.
- Memiliki seed data agar aplikasi dapat langsung diuji.
- Tidak menggunakan dummy data sebagai pengganti fitur backend yang sebenarnya.

## 13. FINAL EXPECTATION

Hasil akhir adalah aplikasi Inventory Control yang benar-benar dapat digunakan untuk:
- Mengelola master barang, kategori, dan supplier.
- Mencatat barang masuk dan keluar.
- Menghitung stok secara otomatis.
- Memberikan peringatan stok minimum.
- Memantau pergerakan barang.
- Melacak seluruh aktivitas pengguna.
- Mengatur hak akses Admin, Supervisor, dan Staff Lapangan.

Prioritaskan fungsionalitas inti, keamanan data, konsistensi stok, dan kemudahan penggunaan dibandingkan kompleksitas desain.

Jangan hanya membuat tampilan statis. Implementasikan backend Laravel, database, autentikasi, relasi, validasi, dan seluruh alur transaksi agar setiap fitur dapat diuji.

