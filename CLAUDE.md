# Dokumentasi Aplikasi Koperasi Simpan Pinjam

## 📋 Daftar Isi

1. [Gambaran Umum](#gambaran-umum)
2. [Teknologi](#teknologi)
3. [Struktur Folder](#struktur-folder)
4. [Database Schema](#database-schema)
5. [Fitur Utama](#fitur-utama)
6. [User & Role](#user--role)
7. [Modul Aplikasi](#modul-aplikasi)

---

## 📌 Gambaran Umum

**Aplikasi Koperasi Simpan Pinjam** adalah sistem manajemen koperasi berbasis web yang dibangun untuk mengelola:

- Data anggota koperasi
- Transaksi simpanan (setoran & penarikan)
- Manajemen pinjaman dan cicilan
- Laporan keuangan
- Manajemen petugas/staff

**Status:** Development/Testing
**Database:** koperasi_simpan_pinjam (MySQL)
**Base URL:** http://localhost (via WAMP)

---

## 🛠️ Teknologi

| Komponen                | Teknologi              |
| ----------------------- | ---------------------- |
| **Backend**             | PHP 8.3.14             |
| **Database**            | MySQL 9.1.0            |
| **Frontend Framework**  | Bootstrap              |
| **Authentication**      | Session-based          |
| **Password Encryption** | MD5 & bcrypt ($2y$10$) |

---

## 📁 Struktur Folder

```
koperasi_simpan_pinjam/
├── 📄 index.php                    # Entry point aplikasi (routing)
├── 📄 README.md                    # Dokumentasi awal
├── 📄 koperasi_simpan_pinjam.sql   # Database backup/schema
│
├── 📁 config/                      # Konfigurasi sistem
│   ├── koneksi.php                 # MySQL connection (localhost, root, "", koperasi_simpan_pinjam)
│   └── url.php                     # Base URL settings
│
├── 📁 auth/                        # Autentikasi
│   ├── login.php                   # Form & proses login
│   └── logout.php                  # Logout handler
│
├── 📁 includes/                    # Layout components (reusable)
│   ├── header.php                  # Header dengan logo/title
│   ├── sidebar.php                 # Menu navigasi (role-based)
│   └── footer.php                  # Footer
│
├── 📁 assets/                      # Static files
│   ├── css/                        # Stylesheet (Bootstrap + custom)
│   ├── js/                         # JavaScript files
│   └── img/                        # Images & logos
│
├── 📁 modules/                     # Core features (fitur utama)
│   ├── 📁 admin/
│   │   └── dashboard.php           # Dashboard admin
│   │
│   ├── 📁 petugas/
│   │   ├── dashboard.php           # Dashboard petugas
│   │   ├── tampil_petugas.php      # List petugas
│   │   ├── detail_petugas.php      # Detail petugas
│   │   ├── tambah_petugas.php      # Form tambah petugas
│   │   ├── edit_petugas.php        # Form edit petugas
│   │   └── hapus_petugas.php       # Proses hapus petugas
│   │
│   ├── 📁 anggota/
│   │   ├── tampil_anggota.php      # List anggota
│   │   ├── detail_anggota.php      # Detail anggota
│   │   ├── tambah_anggota.php      # Form tambah anggota
│   │   ├── edit_anggota.php        # Form edit anggota
│   │   └── hapus_anggota.php       # Proses hapus anggota
│   │
│   ├── 📁 master/                  # Master data (Admin only)
│   │   ├── 📁 jenis_simpanan/
│   │   │   ├── index.php           # List jenis simpanan
│   │   │   ├── tambah.php          # Form tambah
│   │   │   ├── edit.php            # Form edit
│   │   │   └── hapus.php           # Proses hapus
│   │   │
│   │   └── 📁 jenis_pinjaman/
│   │       ├── index.php           # List jenis pinjaman
│   │       ├── tambah.php          # Form tambah
│   │       ├── edit.php            # Form edit
│   │       └── hapus.php           # Proses hapus
│   │
│   ├── 📁 transaksi/
│   │   ├── setoran.php             # Form & proses setoran simpanan
│   │   ├── penarikan.php           # Form & proses penarikan simpanan
│   │   ├── koreksi_setoran.php     # Koreksi transaksi yang salah
│   │   └── edit_transaksi.php      # Edit transaksi
│   │
│   ├── 📁 pinjaman/
│   │   ├── pengajuan.php           # Form pengajuan pinjaman
│   │   ├── persetujuan.php         # Persetujuan pengajuan (Admin approval)
│   │   ├── persetujuan_pengajuan_adm.php  # Review pengajuan
│   │   ├── pencairan.php           # Proses pencairan dana
│   │   ├── angsuran.php            # Pembayaran angsuran
│   │   ├── denda.php               # Pencatatan denda keterlambatan
│   │   └── pelunasan.php           # Proses pelunasan (lunas)
│   │
│   ├── 📁 laporan/
│   │   ├── laporan_simpanan.php    # Laporan transaksi simpanan
│   │   ├── laporan_pinjaman.php    # Laporan pinjaman
│   │   ├── laporan_angsuran.php    # Laporan cicilan
│   │   ├── laporan_transaksi.php   # Laporan umum transaksi
│   │   ├── cetak_simpanan.php      # Cetak laporan simpanan
│   │   ├── cetak_pinjaman.php      # Cetak laporan pinjaman
│   │   ├── cetak_angsuran.php      # Cetak laporan angsuran
│   │   ├── cetak_transaksi.php     # Cetak laporan transaksi
│   │   ├── export_simpanan.php     # Export simpanan (Excel/PDF)
│   │   ├── export_pinjaman.php     # Export pinjaman
│   │   └── export_angsuran.php     # Export angsuran
│   │
│   └── 📁 pengaturan/
│       └── profil.php              # Edit profil & ubah password
│
├── 📁 halaman_anggota/             # Portal khusus anggota
│   ├── dashboard.php               # Dashboard anggota
│   ├── simpanan_saya.php           # Riwayat simpanan
│   ├── pinjaman_saya.php           # Riwayat pinjaman
│   ├── pengajuan_anggota.php       # Pengajuan pinjaman dari anggota
│   ├── profil_saya.php             # Profil anggota
│   ├── cetak_buku_simpanan.php     # Cetak buku tabungan
│   └── dashboard.php               # Home anggota
│
└── 📁 uploads/                     # File uploads (foto, KTP, dokumen)
```

---

## 🗄️ Database Schema

**Database Name:** `koperasi_simpan_pinjam`
**Charset:** utf8mb4
**Collation:** utf8mb4_0900_ai_ci

### Tabel-Tabel Utama

#### 1. **users** - Akun Login

```
Kolom               | Tipe               | Keterangan
--------------------|-------------------|-----------------------------
id_user            | VARCHAR(10) PK    | ID unik user (USR001, USR002, dll)
username           | VARCHAR(50)       | Username login
password           | VARCHAR(255)      | Password (MD5 atau bcrypt)
role               | ENUM('admin','petugas','anggota')
id_anggota         | VARCHAR(10) FK    | Referensi ke tabel anggota (jika role=anggota)
id_petugas         | VARCHAR(10) FK    | Referensi ke tabel petugas_koperasi (jika role=petugas)
```

**Sample Data:**

- admin1 / (password hash) - role: admin
- petugas1 - role: petugas, linked ke P001
- anggota1 - role: anggota, linked ke A001

---

#### 2. **anggota** - Data Anggota Koperasi

```
Kolom               | Tipe               | Keterangan
--------------------|-------------------|-----------------------------
id_anggota         | VARCHAR(10) PK    | A001, A002, A003, dll
nama               | VARCHAR(100)      | Nama lengkap anggota
alamat             | TEXT              | Alamat tinggal
tgl_lhr / tanggal_lahir | DATE         | Tanggal lahir
tmp_lhr / tempat_lahir  | VARCHAR(50)  | Tempat lahir
j_kel              | ENUM('L','P')     | Jenis kelamin
status             | VARCHAR(20)       | Status anggota (aktif/nonaktif)
no_tlp             | VARCHAR(15)       | Nomor telepon
nik                | VARCHAR(30)       | Nomor identitas (KTP)
pekerjaan          | VARCHAR(100)      | Pekerjaan
email              | VARCHAR(100)      | Email
tanggal_daftar     | DATE              | Tanggal pendaftaran
foto               | VARCHAR(255)      | Path ke foto profil
foto_ktp           | VARCHAR(255)      | Path ke foto KTP
ket                | TEXT              | Keterangan tambahan
```

**Sample Data:**

- A001: Ubaidilah Baru (aktif) - 0987654321
- A002: Reno (aktif)
- A003: Daffa (aktif)
- A004: Thalita Hasna Humaira (aktif)

---

#### 3. **petugas_koperasi** - Data Staff/Petugas

```
Kolom               | Tipe               | Keterangan
--------------------|-------------------|-----------------------------
id_petugas         | VARCHAR(10) PK    | P001, P002, P003, dll (format: P + nomor)
nama               | VARCHAR(100)      | Nama petugas
alamat             | TEXT              | Alamat
no_tlp             | VARCHAR(15)       | Nomor telepon
tmp_lhr            | VARCHAR(50)       | Tempat lahir
tgl_lhr            | DATE              | Tanggal lahir
j_kel              | ENUM('L','P')     | Jenis kelamin
status             | ENUM('aktif','nonaktif')
ket                | TEXT              | Keterangan/posisi (Petugas Pinjaman, Kasir, dll)
foto_ktp           | VARCHAR(255)      | Path ke foto KTP
```

**Sample Data:**

- P001: Muhammad Rasyid - Petugas Pinjaman
- P002: Budi Santoso - Petugas Kasir
- P003: Siti Aisyah - Petugas Simpanan
- P004: Ubaidilah - Staff

---

#### 4. **jenis_simpanan** - Tipe Produk Simpanan

```
Kolom               | Tipe               | Keterangan
--------------------|-------------------|-----------------------------
id                 | INT AUTO_INCREMENT | ID unik
kode               | VARCHAR(20) UQ    | Kode unik (HAJI, UMROH, DEPOSITO, dll)
nama_jenis         | VARCHAR(100)      | Nama produk
deskripsi          | TEXT              | Deskripsi produk
minimum            | DECIMAL(12,2)     | Minimum setoran
maksimum           | DECIMAL(12,2)     | Maksimum setoran (optional)
bagi_hasil         | DECIMAL(5,2)      | Tingkat bagi hasil (%)
status             | ENUM('aktif','nonaktif')
```

**Sample Data:**

1. HAJI - Simpanan Haji (min: 50k, bagi hasil: 3.5%)
2. UMROH - Simpanan Umroh (min: 50k, bagi hasil: 3.5%)
3. DEPOSITO - Simpanan Deposito (min: 1jt, maks: 100jt, bagi hasil: 5%)
4. PENDIDIKAN - Simpanan Pendidikan (min: 25k, bagi hasil: 2.5%)
5. HARI_RAYA - Simpanan Hari Raya (min: 20k, bagi hasil: 2%)
6. POKOK - Simpanan Pokok (min: 100k, bagi hasil: 0%) - Setoran awal daftar
7. WAJIB - Simpanan Wajib (min: 50k, bagi hasil: 0%) - Setoran rutin bulanan
8. SUKARELA - Simpanan Sukarela (min: 10k, bagi hasil: 1.5%) - Bebas setor/tarik

---

#### 5. **jenis_pinjaman** - Tipe Produk Pinjaman

```
Kolom               | Tipe               | Keterangan
--------------------|-------------------|-----------------------------
id                 | INT AUTO_INCREMENT | ID unik
kode               | VARCHAR(20) UQ    | Kode (UMUM, PENDIDIKAN, USAHA, MENDESAK)
nama_jenis         | VARCHAR(100)      | Nama produk pinjaman
max_pinjaman       | DECIMAL(15,2)     | Maksimum jumlah pinjaman
tenor_max          | INT               | Tenor maksimum (bulan)
bunga              | DECIMAL(5,2)      | Tingkat bunga (% per tahun)
status             | ENUM('aktif','nonaktif')
```

**Sample Data:**

1. UMUM - Pinjaman Umum (max: 10jt, tenor: 24, bunga: 2.5%)
2. PENDIDIKAN - Pinjaman Pendidikan (max: 15jt, tenor: 36, bunga: 1.5%)
3. USAHA - Pinjaman Modal Usaha (max: 25jt, tenor: 36, bunga: 2%)
4. MENDESAK - Pinjaman Mendesak (max: 5jt, tenor: 12, bunga: 3%)

---

#### 6. **pinjaman** - Pengajuan & Status Pinjaman

```
Kolom                  | Tipe               | Keterangan
-----------------------|-------------------|-----------------------------
id                     | INT AUTO_INCREMENT | ID unik pinjaman
kode_pinjaman          | VARCHAR(20) UQ    | Kode format: PJM-YYYYMMDD-#### (PJM-20260516-0001)
id_anggota             | VARCHAR(25) FK    | Referensi ke tabel anggota
id_jenis_pinjaman      | INT FK            | Referensi ke tabel jenis_pinjaman
id_petugas             | VARCHAR(25) FK    | Petugas yang menangani
acc_oleh               | VARCHAR(10)       | Admin yang approve (ID atau kode)
jumlah                 | DECIMAL(12,2)     | Jumlah pinjaman yang diminta
tenor                  | INT               | Jangka waktu (bulan)
bunga                  | DECIMAL(5,2)      | Persentase bunga
total_bunga            | DECIMAL(15,2)     | Total bunga (perhitungan)
total_pinjaman         | DECIMAL(15,2)     | Jumlah pokok + bunga
cicilan_perbulan       | DECIMAL(15,2)     | Angsuran per bulan
sisa_pinjaman          | DECIMAL(15,2)     | Sisa yang belum dibayar
tanggal_pengajuan      | DATE              | Tgl pengajuan
status                 | ENUM              | menunggu → diajukan → disetujui → ditolak / dicairkan → lunas
tanggal_acc            | DATETIME          | Tgl approval dari admin
tanggal_pencairan      | DATETIME          | Tgl pencairan dana
diajukan_oleh          | VARCHAR(100)      | Nama pengaju (anggota/petugas)
keterangan             | VARCHAR(255)      | Catatan/deskripsi pengajuan dari petugas
alasan_penolakan       | TEXT              | Alasan jika pinjaman ditolak (admin)
dicairkan_oleh         | VARCHAR(10)       | ID petugas pencairan
```

**Status Flow:** menunggu → diajukan → disetujui → dicairkan → lunas (atau ditolak)

**Sample Data:**

- PJM-20260506-0001: A001 minjam 5jt (UMUM), tenor 10 bulan, status: lunas
- PJM-20260516-0001: A002 minjam 5jt (UMUM), tenor 20 bulan, status: lunas
- PJM-20260517-0004: A001 minjam 10k (MENDESAK), tenor 11 bulan, status: dicairkan (cicilan ongoing)

---

#### 7. **angsuran** - Cicilan Pinjaman

```
Kolom                  | Tipe               | Keterangan
-----------------------|-------------------|-----------------------------
id_angsuran            | INT AUTO_INCREMENT | ID unik
id_pinjaman            | INT FK            | Referensi ke tabel pinjaman
angsuran_ke            | INT               | Nomor cicilan ke-berapa (1, 2, 3, dll)
jatuh_tempo            | DATE              | Tanggal deadline pembayaran
pokok                  | DECIMAL(15,2)     | Bagian pokok pinjaman
bunga                  | DECIMAL(15,2)     | Bagian bunga
total_angsuran         | DECIMAL(15,2)     | Total = pokok + bunga
denda                  | DECIMAL(15,2)     | Denda keterlambatan
hari_telat             | INT               | Jumlah hari keterlambatan
tanggal_bayar          | DATETIME          | Tgl pembayaran (jika sudah bayar)
status_bayar           | ENUM              | belum_bayar / lunas / terlambat
nominal_dibayar        | DECIMAL(15,2)     | Jumlah yang dibayarkan
```

**Status:** belum_bayar | lunas | terlambat

---

#### 8. **denda_pembayaran** - Pencatatan Denda

```
Kolom                  | Tipe               | Keterangan
-----------------------|-------------------|-----------------------------
id_denda               | INT AUTO_INCREMENT | ID unik
id_angsuran            | INT FK            | Referensi ke tabel angsuran
tanggal_bayar          | DATETIME          | Tgl pembayaran denda
total_denda            | DECIMAL(15,2)     | Jumlah denda yang dibayar
dibayar_oleh           | VARCHAR(20)       | User yang mencatat (admin1, petugas1, dll)
```

---

#### 9. **simpanan** - Transaksi Simpanan (Setoran & Penarikan)

```
Kolom                  | Tipe               | Keterangan
-----------------------|-------------------|-----------------------------
id                     | INT AUTO_INCREMENT | ID unik
kode_transaksi         | VARCHAR(20)       | Kode format: SET-YYYYMMDD-#### atau TAR-YYYYMMDD-####
tanggal                | DATE              | Tanggal transaksi
anggota_id             | INT               | Referensi ke ID anggota (numeric)
id_jenis_simpanan      | INT FK            | Referensi ke tabel jenis_simpanan
tipe                   | ENUM              | setoran / penarikan
jumlah                 | DECIMAL(12,2)     | Jumlah uang (setoran positif, penarikan positif)
keterangan             | TEXT              | Catatan/deskripsi
created_at             | TIMESTAMP         | Waktu pencatatan
```

**Sample Data:**

- SET-20260505-0002: Setoran 9,999,999,999.99 simpanan haji
- TAR-20260505-0001: Penarikan 100k simpanan hari raya
- SET-20260519-0001: Setoran 1jt simpanan deposito

---

### Relationship Diagram

```
users
  ├─→ FK: id_anggota → anggota (PK: id_anggota)
  └─→ FK: id_petugas → petugas_koperasi (PK: id_petugas)

pinjaman
  ├─→ FK: id_anggota → anggota (PK: id_anggota)
  ├─→ FK: id_jenis_pinjaman → jenis_pinjaman (PK: id)
  └─→ FK: id_petugas → petugas_koperasi (PK: id_petugas)

angsuran
  └─→ FK: id_pinjaman → pinjaman (PK: id) [CASCADE DELETE]

denda_pembayaran
  └─→ FK: id_angsuran → angsuran (PK: id_angsuran) [CASCADE DELETE]

pelunasan
  └─→ FK: id_pinjaman → pinjaman (PK: id) [CASCADE DELETE]

simpanan
  ├─→ FK: anggota_id → anggota (PK: id_anggota)
  └─→ FK: id_jenis_simpanan → jenis_simpanan (PK: id)
```

---

## 🎯 Fitur Utama

### 1. **Manajemen Anggota**

- ✅ View daftar anggota
- ✅ Tambah anggota baru (dengan upload foto & KTP)
- ✅ Edit data anggota
- ✅ Hapus anggota
- ✅ Detail profil anggota

### 2. **Manajemen Simpanan**

- ✅ Setoran simpanan (berbagai jenis produk)
- ✅ Penarikan simpanan
- ✅ Koreksi transaksi yang salah
- ✅ Riwayat simpanan per anggota
- ✅ Laporan simpanan (view, cetak, export)

### 3. **Manajemen Pinjaman**

- ✅ Pengajuan pinjaman oleh anggota
- ✅ Persetujuan pinjaman (admin)
- ✅ Pencairan dana ke anggota
- ✅ Pembayaran angsuran (cicilan)
- ✅ Pencatatan denda keterlambatan
- ✅ Pelunasan pinjaman (marking as selesai)
- ✅ Laporan pinjaman & cicilan

### 4. **Master Data**

- ✅ CRUD jenis simpanan
- ✅ CRUD jenis pinjaman
- ✅ Pengaturan tenor, bunga, limit

### 5. **Manajemen Petugas/Staff**

- ✅ View daftar petugas
- ✅ Tambah petugas
- ✅ Edit petugas
- ✅ Hapus petugas

### 6. **Laporan**

- ✅ Laporan simpanan
- ✅ Laporan pinjaman
- ✅ Laporan angsuran
- ✅ Laporan transaksi
- ✅ Export ke format cetak
- ✅ Export ke Excel/PDF (planned)

### 7. **Portal Anggota**

- ✅ Dashboard pribadi
- ✅ Lihat riwayat simpanan
- ✅ Lihat riwayat pinjaman
- ✅ Pengajuan pinjaman langsung
- ✅ Cetak buku simpanan
- ✅ Edit profil

### 8. **Pengaturan**

- ✅ Edit profil user
- ✅ Ubah password

---

## 👥 User & Role

### Role System

| Role        | Akses           | Fitur                                                                       |
| ----------- | --------------- | --------------------------------------------------------------------------- |
| **Admin**   | Penuh           | Kelola semua data, approval pinjaman, master data, laporan, user management |
| **Petugas** | Terbatas        | Input transaksi, lihat laporan, asistensi proses approval                   |
| **Anggota** | Sangat terbatas | Portal pribadi, ajukan pinjaman, lihat riwayat simpanan & pinjaman          |

### Sample Users

```
Username    | Password      | Role     | Linked To
------------|---------------|----------|-------------------
admin1      | (MD5 hash)    | admin    | -
admin2      | (MD5 hash)    | admin    | -
petugas1    | (bcrypt)      | petugas  | P001 (Muhammad Rasyid)
petugas9    | (bcrypt)      | petugas  | P004 (Ubaidilah)
anggota1    | (bcrypt)      | anggota  | A001 (Ubaidilah Baru)
anggota2    | (bcrypt)      | anggota  | A005
anggota3    | (bcrypt)      | anggota  | A005
```

---

## 📊 Modul Aplikasi

### 1. **Admin Dashboard** (`modules/admin/dashboard.php`)

- Ringkasan statistik (Total anggota, simpanan, pinjaman)
- Verifikasi & persetujuan pengajuan pinjaman
- Akses ke semua modul master data
- Akses penuh ke laporan

### 2. **Petugas Dashboard** (`modules/petugas/dashboard.php`)

- Dashboard operasional
- Input transaksi (setoran, penarikan, angsuran)
- View laporan

### 3. **Anggota Dashboard** (`halaman_anggota/dashboard.php`)

- Info pribadi
- Ringkas riwayat simpanan & pinjaman terbaru
- Link ke portal lengkap

### 4. **Master Data**

- **Jenis Simpanan**: Kelola produk simpanan (kode, bagi hasil, minimum)
- **Jenis Pinjaman**: Kelola produk pinjaman (bunga, tenor, limit)

### 5. **Transaksi**

- **Setoran**: Catat uang masuk
- **Penarikan**: Catat uang keluar
- **Koreksi**: Fix transaksi yang salah

### 6. **Pinjaman**

- **Pengajuan**: Form peminjaman → auto create kode PJM-YYYYMMDD-####
- **Persetujuan**: Admin review & approve/reject
- **Pencairan**: Transfer dana ke anggota
- **Angsuran**: Catat pembayaran cicilan
- **Denda**: Catat penalti keterlambatan
- **Pelunasan**: Tandai pinjaman lunas

### 7. **Laporan**

- 4 tipe laporan utama: Simpanan, Pinjaman, Angsuran, Transaksi
- Fitur cetak & export untuk setiap laporan

---

## 🔧 Konfigurasi

### Database Connection (`config/koneksi.php`)

```php
$koneksi = mysqli_connect("localhost", "root", "", "koperasi_simpan_pinjam");
```

- **Host**: localhost
- **User**: root
- **Password**: (kosong)
- **Database**: koperasi_simpan_pinjam

### Authentication Flow

1. User akses `index.php`
2. Cek `$_SESSION['login']` → redirect ke `auth/login.php` jika belum login
3. Setelah login, set `$_SESSION['role']` & `$_SESSION['username']`
4. Redirect ke dashboard sesuai role:
   - Admin → `modules/admin/dashboard.php`
   - Petugas → `modules/petugas/dashboard.php`
   - Anggota → `halaman_anggota/simpanan_saya.php`

---

## 📈 Workflow Utama

### Workflow Setoran Simpanan

```
1. Petugas/Anggota → modules/transaksi/setoran.php
2. Input: Anggota, Jenis Simpanan, Jumlah
3. System generate kode: SET-YYYYMMDD-####
4. Save ke tabel `simpanan` (tipe: setoran)
5. Tampil di riwayat anggota & laporan
```

### Workflow Penarikan Simpanan

```
1. Petugas/Anggota → modules/transaksi/penarikan.php
2. Input: Anggota, Jenis Simpanan, Jumlah
3. System generate kode: TAR-YYYYMMDD-####
4. Save ke tabel `simpanan` (tipe: penarikan)
5. Tampil di riwayat anggota & laporan
```

### Workflow Pengajuan Pinjaman

```
1. Anggota → halaman_anggota/pengajuan_anggota.php
   ATAU
   Petugas → modules/pinjaman/pengajuan.php
2. Input: Jenis Pinjaman, Jumlah, Tenor
3. System kalkulasi:
   - Total Bunga = Jumlah × Bunga% × (Tenor/12)
   - Total Pinjaman = Jumlah + Total Bunga
   - Cicilan/Bulan = Total Pinjaman / Tenor
4. Generate kode: PJM-YYYYMMDD-####
5. Status: "menunggu" / "diajukan"
6. Save ke tabel `pinjaman`
```

### Workflow Persetujuan Pinjaman

```
1. Admin → modules/pinjaman/persetujuan.php
2. View pengajuan dengan status "diajukan"
3. Admin dapat:
   - Approve → status: "disetujui"
   - Reject → status: "ditolak"
4. Jika approve:
   - Pencairan → modules/pinjaman/pencairan.php
   - Catat tanggal pencairan (tanggal_pencairan)
   - Status: "dicairkan"
   - Create auto-generated `angsuran` entries (1 hingga tenor)
```

### Workflow Pembayaran Angsuran

```
1. Anggota/Petugas → modules/pinjaman/angsuran.php
2. Input: Pinjaman, Nomor Angsuran, Jumlah Bayar
3. Update:
   - angsuran.tanggal_bayar = hari ini
   - angsuran.status_bayar = "lunas"
   - angsuran.nominal_dibayar = jumlah bayar
4. Hitung hari keterlambatan jika past due
5. Jika ada keterlambatan:
   - modules/pinjaman/denda.php
   - Catat denda ke tabel `denda_pembayaran`
6. Update sisa_pinjaman di tabel `pinjaman`
```

### Workflow Pelunasan Pinjaman

```
1. Petugas/Admin → modules/pinjaman/pelunasan.php
2. Verifikasi semua angsuran sudah lunas
3. Create record di tabel `pelunasan`:
   - Catat tanggal pelunasan
   - Catat total dibayar & total denda
4. Update:
   - pinjaman.status = "lunas"
   - pinjaman.sisa_pinjaman = 0
```

---

## 📝 Catatan Penting

### Password Encryption

- **Admin:** MD5 (5505a...) - kurang aman, perlu update ke bcrypt
- **Petugas & Anggota:** bcrypt ($2y$10$...)

### Upload Files

- Foto profil & KTP tersimpan di folder `/uploads/`
- Naming convention: `{timestamp}_{type}_{original_name}`

### Kode Auto-Generate

- **Anggota:** A001, A002, A003, ... (numeric)
- **Petugas:** P001, P002, P003, ...
- **Pinjaman:** PJM-YYYYMMDD-#### (PJM-20260516-0001)
- **Transaksi Simpanan:** SET-YYYYMMDD-#### atau TAR-YYYYMMDD-####

### Status Tracking

- **Pinjaman:** menunggu → diajukan → disetujui → dicairkan → lunas
- **Angsuran:** belum_bayar → lunas / terlambat
- **Petugas/Anggota:** aktif / nonaktif

---

## 🚀 Next Steps / TODO

- [ ] Update admin password ke bcrypt
- [ ] Implementasi OTP/2FA untuk security
- [ ] Tambah fitur backup otomatis
- [ ] Optimasi laporan dengan chart/grafik
- [ ] Email notification untuk approval pinjaman
- [ ] Mobile-responsive design untuk anggota portal
- [ ] Audit log untuk semua transaksi
- [ ] API untuk integrasi pihak ketiga

---

**Last Updated:** May 22, 2026
**Created by:** Development Team
