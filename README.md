# Aplikasi Koperasi Simpan Pinjam

Aplikasi Koperasi Simpan Pinjam berbasis Web yang dibangun menggunakan PHP dan antarmuka berbasis Bootstrap. Aplikasi ini dirancang untuk memfasilitasi manajemen data anggota, simpanan, pinjaman, serta berbagai jenis transaksi pada sebuah instansi koperasi.

## Fitur Utama & Modul

Aplikasi ini dibagi menjadi beberapa modul utama yang aksesnya disesuaikan dengan peran (*role*) pengguna, seperti `admin` dan `petugas`:

### 1. Dashboard
- Menampilkan ringkasan informasi penting seperti Total Anggota, Total Simpanan, dan Total Pinjaman.

### 2. Data Anggota
- Manajemen data diri anggota koperasi yang terdaftar.

### 3. Master Data (Khusus Admin)
- **Jenis Simpanan**: Mengelola jenis-jenis produk simpanan (misal: Simpanan Pokok, Wajib, Sukarela).
- **Jenis Pinjaman**: Mengelola jenis-jenis produk pinjaman yang disediakan.
- **Data Petugas**: Manajemen staf pengelola (operator/admin) koperasi, termasuk format ID Petugas (misal: `P001`, `P002`).

### 4. Transaksi
- **Setoran**: Mencatat uang masuk / setoran simpanan dari anggota.
- **Penarikan**: Mencatat uang keluar / penarikan simpanan oleh anggota.
- **Koreksi Transaksi**: Fasilitas untuk memperbaiki data transaksi yang salah input.

### 5. Pinjaman & Angsuran
- **Pengajuan**: Proses penginputan permohonan pinjaman oleh anggota.
- **Persetujuan**: Proses verifikasi dan persetujuan (ACC) permohonan pinjaman oleh Admin.
- **Pencairan**: Proses pencairan dana ke anggota setelah pinjaman disetujui.
- **Pembayaran Angsuran**: Pencatatan pembayaran cicilan bulanan pinjaman.
- **Denda Keterlambatan**: Pencatatan sanksi finansial (denda) jika terdapat keterlambatan bayar angsuran.
- **Pelunasan**: Proses penutupan buku jika pinjaman telah lunas seluruhnya.

### 6. Laporan
- **Laporan Simpanan**: Rekapitulasi transaksi simpanan koperasi.
- **Laporan Pinjaman**: Rekapitulasi pengajuan dan pencairan pinjaman.
- **Laporan Angsuran**: Rekapitulasi riwayat cicilan pinjaman.

### 7. Pengaturan
- **Profil**: Mengelola profil akun pengguna yang sedang login.
- **Ubah Password**: Memperbarui kata sandi akun keamanan.

---

## Struktur Direktori Proyek

- `assets/` : Menyimpan file-file pendukung tampilan seperti CSS (termasuk kustomisasi Bootstrap), JavaScript, dan gambar.
- `auth/` : Berisi skrip untuk mengelola autentikasi pengguna (proses *Login* dan *Logout*).
- `config/` : Menyimpan pengaturan krusial, seperti koneksi ke database dan base URL.
- `includes/` : Menyimpan elemen layout web yang *reusable*, seperti `header.php`, `sidebar.php` (berisi menu navigasi utama), dan `footer.php`.
- `modules/` : Tempat bagi skrip inti (*core*) dari semua fitur aplikasi, dipisah dalam folder menurut fungsinya masing-masing:
  - `/anggota`
  - `/master` (terdiri dari jenis simpanan, jenis pinjaman, dll)
  - `/petugas`
  - `/transaksi` (setoran, penarikan, koreksi)
  - `/pinjaman` (pengajuan, persetujuan, pencairan, pelunasan)
  - `/angsuran` (pembayaran, denda)
  - `/laporan`
  - `/pengaturan`

## Teknologi yang Digunakan

- **Backend**: PHP (Procedural)
- **Frontend**: HTML5, CSS3, Bootstrap (untuk desain yang responsif dan rapi)
- **Database**: MySQL/MariaDB

## Manajemen Pengguna (Role System)
1. **Admin**: Punya otoritas penuh (*Full Access*) terhadap semua fitur termasuk Master Data, validasi/persetujuan pinjaman, dan melihat seluruh Laporan.
2. **Petugas**: Memiliki akses khusus untuk membantu operasional sehari-hari seperti manajemen data anggota, input transaksi simpan-pinjam rutin, serta melihat data pengajuan.
3. **Anggota**: Memiliki akses terbatas (*Read-Only*) khusus untuk melihat riwayat transaksi dan informasi total saldo simpanan atau pinjamannya sendiri.
