# Paket Layanan Foto Pre-Wedding - TWOPAD PHOTO SERIES

✅ **Status: SUDAH TERINTEGRASI DI SISTEM CRM**

Sistem CRM ini sekarang sudah mendukung 3 paket layanan Foto Pre-Wedding dengan detail sebagai berikut:

---

## 1. Paket Meukanciah - Rp 4.600.000

### Mencakup:

- **Akad**
- **Post Wedding (PW)**
- **Resepsi (Intal Linto)**
- **Antar Dara Baroe**
- **Album 80 Lembar**
- **Manoe Pucok**
- **Cetak 24 inch + Bingkai (2 lembar)**
- **File Photo full edit (Google Drive)**
- **Cetak 12 inch + Bingkai (2 lembar)**
- **Flash Disk 16 GB (File Photo)**
- **Bainai**

---

## 2. Paket Meukeutam - Rp 3.600.000

### Mencakup:

- **Akad**
- **Pre/Post Wedding (PW)**
- **Resepsi (Intal Linto)**
- **Album 80 Lembar**
- **Manoe Pucok**
- **Cetak 24 inch + Bingkai (2 lembar)**
- **File Photo full edit (Google Drive)**
- **Flashdisk 16GB (File Photo)**
- **FREE STUDIO (OPSIONAL)**

---

## 3. Paket Meuhasee - Rp 1.700.000

### Mencakup:

- **Akad**
- **Pre/Post Wedding (PW)**
- **Album 40 Lembar**
- **Cetak 12 inch + Bingkai (2 lembar)**
- **File Photo full edit (Google Drive)**
- **Flashdisk 16GB (File Photo)**

---

## Fitur yang Sudah Ditambahkan

### 1. Database & Model

- ✅ Kolom `description` ditambahkan ke tabel `services`
- ✅ Model `Service` sudah updated dengan field description
- ✅ Data seeder sudah include 3 paket pre-wedding

### 2. Form Input

- ✅ Form **Tambah Layanan** sudah memiliki textarea untuk deskripsi
- ✅ Form **Edit Layanan** sudah dilengkapi field description
- ✅ Validation di controller sudah mencakup field description (nullable)

### 3. Tampilan

- ✅ Tabel **Paket Layanan** menampilkan kolom deskripsi
- ✅ Deskripsi ditampilkan dengan format yang rapi (pre-line, limited 100 karakter)
- ✅ Semua paket Pre-Wedding sudah tersedia di sistem

---

## Cara Menggunakan di Sistem CRM

### 1. Melihat Paket Pre-Wedding

1. Login ke sistem CRM
2. Buka menu **Paket Layanan**
3. Anda akan melihat 3 paket Pre-Wedding beserta deskripsinya

### 2. Membuat Invoice untuk Klien Pre-Wedding

1. Buka menu **Invoice**
2. Klik **Buat Invoice**
3. Pilih klien yang ingin booking pre-wedding
4. Di dropdown paket/service, pilih salah satu:
    - Foto Pre-Wedding - Paket Meukanciah (Rp 4.600.000)
    - Foto Pre-Wedding - Paket Meukeutam (Rp 3.600.000)
    - Foto Pre-Wedding - Paket Meuhasee (Rp 1.700.000)
5. Sistem akan otomatis mengisi harga sesuai paket
6. Lengkapi informasi lain (due date, dll) dan simpan

### 3. Menambahkan Paket Pre-Wedding Baru

Jika ingin menambahkan paket baru atau custom:

1. Buka menu **Paket Layanan**
2. Klik **Tambah Layanan**
3. Isi form:
    - **Nama Layanan**: Misal "Foto Pre-Wedding - Paket Custom"
    - **Harga**: Masukkan harga dalam Rupiah
    - **Tipe**: Pilih "Sekali Bayar"
    - **Deskripsi**: Isi detail fitur paket (gunakan enter untuk baris baru)
4. Klik **Simpan**

---

## Catatan Penting

- ✅ Semua paket Pre-Wedding menggunakan tipe **"Sekali Bayar"** (one_time)
- ✅ Harga sudah disesuaikan dengan katalog TWOPAD PHOTO SERIES
- ✅ Deskripsi paket ditampilkan otomatis di tabel dan form
- ✅ Paket dapat diedit atau dihapus sewaktu-waktu melalui dashboard
- ✅ Data sudah ada di database dan siap digunakan

---

## Technical Changes Summary

File yang diubah/ditambahkan:

1. `database/migrations/2026_01_31_143742_add_description_to_services_table.php` - Migration untuk kolom description
2. `database/seeders/DatabaseSeeder.php` - Menambahkan 3 paket pre-wedding
3. `app/Models/Service.php` - Menambahkan description ke fillable
4. `app/Http/Controllers/ServiceController.php` - Menambahkan validation untuk description
5. `resources/views/services/create.blade.php` - Form textarea untuk description
6. `resources/views/services/edit.blade.php` - Form textarea untuk description
7. `resources/views/services/index.blade.php` - Kolom description di tabel
8. `PAKET_PREWEDDING.md` - Dokumentasi lengkap (file ini)

---

## Support

Jika ada pertanyaan atau ingin menambahkan paket lainnya, silakan hubungi administrator sistem atau developer.

## 1. Paket Meukanciah - Rp 4.600.000

### Mencakup:

- **Akad**
- **Post Wedding (PW)**
- **Resepsi (Intal Linto)**
- **Antar Dara Baroe**
- **Album 80 Lembar**
- **Manoe Pucok**
- **Cetak 24 inch + Bingkai (2 lembar)**
- **File Photo full edit (Google Drive)**
- **Cetak 12 inch + Bingkai (2 lembar)**
- **Flash Disk 16 GB (File Photo)**
- **Bainai**

---

## 2. Paket Meukeutam - Rp 3.600.000

### Mencakup:

- **Akad**
- **Pre/Post Wedding (PW)**
- **Resepsi (Intal Linto)**
- **Album 80 Lembar**
- **Manoe Pucok**
- **Cetak 24 inch + Bingkai (2 lembar)**
- **File Photo full edit (Google Drive)**
- **Flashdisk 16GB (File Photo)**
- **FREE STUDIO (OPSIONAL)**

---

## 3. Paket Meuhasee - Rp 1.700.000

### Mencakup:

- **Akad**
- **Pre/Post Wedding (PW)**
- **Album 40 Lembar**
- **Cetak 12 inch + Bingkai (2 lembar)**
- **File Photo full edit (Google Drive)**
- **Flashdisk 16GB (File Photo)**

---

## Cara Menggunakan di Sistem CRM

### 1. Menjalankan Seeder (Untuk Setup Awal)

Untuk menambahkan paket-paket ini ke database, jalankan:

```bash
php artisan db:seed
```

Atau jika ingin refresh database dan re-seed semua data:

```bash
php artisan migrate:fresh --seed
```

### 2. Menambahkan Manual Melalui Dashboard

1. Login ke sistem CRM
2. Buka menu **Paket Layanan**
3. Klik **Tambah Layanan**
4. Isi form dengan:
    - **Nama Layanan**: Pilih salah satu dari paket di atas
    - **Harga**: Sesuai paket
    - **Tipe**: Sekali Bayar (one_time)
5. Klik **Simpan**

### 3. Membuat Invoice untuk Klien

1. Buka menu **Invoice**
2. Klik **Buat Invoice**
3. Pilih klien
4. Pilih paket Pre-Wedding yang diinginkan
5. Sistem akan otomatis mengisi harga sesuai paket
6. Lengkapi informasi lain dan simpan

---

## Catatan Penting

- Semua paket Pre-Wedding menggunakan tipe **"Sekali Bayar"** (one_time), berbeda dengan layanan website yang biasanya berlangganan
- Harga sudah disesuaikan dengan katalog TWOPAD PHOTO SERIES
- Paket dapat disesuaikan atau ditambahkan manual melalui dashboard CRM

---

## Support

Jika ada pertanyaan atau ingin menambahkan paket lainnya, silakan hubungi administrator sistem.
