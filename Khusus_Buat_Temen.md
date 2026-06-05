# PANDUAN SETUP PROJECT AGROSYS
> Baca sampai habis dulu sebelum mulai, biar nggak bolak-balik error 🙏

---

## YANG KAMU BUTUHKAN SEBELUM MULAI

Pastikan software ini sudah terinstall di laptop kamu:

| Software | Versi Minimum | Cek dengan perintah |
|----------|---------------|---------------------|
| **PHP** | 8.2 ke atas | `php -v` |
| **Composer** | 2.x | `composer -V` |
| **Node.js** | 18 ke atas | `node -v` |
| **MySQL** | 8.x | (via XAMPP/Laragon/dll) |
| **XAMPP / Laragon** | Bebas | Pastikan Apache + MySQL nyala |

> Kalau belum install salah satu, install dulu sebelum lanjut.

---

## LANGKAH 1 — IMPORT DATABASE

Kamu sudah dapat file `.sql` dari temanmu. Sekarang import ke phpMyAdmin:

1. Buka browser → `http://localhost/phpmyadmin`
2. Di panel kiri, klik **"New"** (atau "Baru")
3. Di kolom nama database ketik: `db_agrosys`
4. Pilih Collation: `utf8mb4_unicode_ci`
5. Klik tombol **"Create"** / **"Buat"**
6. Setelah database terbuat, klik nama `db_agrosys` di panel kiri
7. Klik tab **"Import"** di bagian atas
8. Klik **"Choose File"** → pilih file `.sql` yang dikasih temanmu
9. Scroll ke bawah → klik **"Go"** / **"Kirim"**
10. Tunggu sampai muncul notifikasi hijau **"Import has been successfully finished"**

✅ Selesai, database sudah siap.

---

## LANGKAH 2 — MASUK KE FOLDER PROJECT

Buka terminal (Command Prompt / PowerShell / Terminal di VS Code), lalu masuk ke folder backend:

```
cd "path\ke\folder\PROJECT TIS REVISI\agrosys-backend"
```

Contoh jika project ada di Desktop:
```
cd "C:\Users\NamaKamu\Desktop\PROJECT TIS REVISI\agrosys-backend"
```

---

## LANGKAH 3 — INSTALL DEPENDENCY PHP

Jalankan perintah ini untuk mengunduh semua package Laravel yang dibutuhkan:

```
composer install
```

> Proses ini butuh koneksi internet dan bisa makan waktu 2–5 menit.
> Jangan ditutup terminalnya sebelum selesai.

Kalau muncul warning tapi tidak ada kata **"error"**, itu normal, lanjutkan saja.

---

## LANGKAH 4 — BUAT FILE .env

File `.env` berisi konfigurasi rahasia (database, API key, dll) dan **tidak ikut di-upload ke GitHub** (sengaja diabaikan).

Kamu harus buat sendiri dari template-nya:

**Windows (Command Prompt):**
```
copy .env.example .env
```

**Windows (PowerShell):**
```
cp .env.example .env
```

Sekarang buka file `.env` yang baru dibuat (pakai Notepad, VS Code, dll), lalu cari bagian **database** dan ubah sesuai laptop kamu:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_agrosys
DB_USERNAME=root
DB_PASSWORD=
```

> - `DB_DATABASE` harus sama persis dengan nama database yang kamu buat tadi: `db_agrosys`
> - `DB_USERNAME` biasanya `root` untuk XAMPP/Laragon
> - `DB_PASSWORD` biasanya kosong untuk XAMPP, isi kalau kamu set password MySQL sendiri

Setelah bagian database, **tambahkan baris ini di bagian paling bawah file .env**:

```env
GROQ_API_KEY=your_groq_key_here

OPENROUTER_API_KEY=your_openrouter_key_here
```

> API key ini untuk fitur AI (scan tanaman dan chat tips tanaman).
> Minta ke temanmu kalau key di atas sudah tidak aktif.

Simpan file `.env`.

---

## LANGKAH 5 — GENERATE APP KEY

Laravel butuh encryption key unik untuk tiap instalasi. Jalankan:

```
php artisan key:generate
```

Kalau berhasil akan muncul: `Application key set successfully.`

---

## LANGKAH 6 — BERSIHKAN CACHE CONFIG

```
php artisan config:clear
php artisan cache:clear
```

---

## LANGKAH 7 — CEK DATABASE (OPSIONAL)

Karena kamu sudah import database dari file `.sql`, tabel-tabel sudah ada. Tapi kalau mau memastikan semua migrasi dikenali Laravel:

```
php artisan migrate:status
```

Kalau semua baris menunjukkan **"Ran"**, berarti database sudah sinkron sempurna.

Kalau ada yang belum (**"Pending"**), jalankan:
```
php artisan migrate
```

> **HATI-HATI:** Jangan jalankan `php artisan migrate:fresh` — perintah itu akan **hapus semua data** di database dan mulai dari nol.

---

## LANGKAH 8 — JALANKAN SERVER

```
php artisan serve
```

Kalau berhasil akan muncul:
```
INFO  Server running on [http://127.0.0.1:8000]
```

Buka browser → `http://127.0.0.1:8000/login`

Kamu harus melihat halaman login Agrosys. ✅

---

## LANGKAH 9 — BUAT AKUN / LOGIN

Karena database sudah diimport dari temanmu, kemungkinan akun temanmu sudah ada di database. Tanyakan **email dan password** yang dia pakai, lalu login.

Kalau ingin buat akun baru sendiri, bisa lewat Postman:
```
POST http://127.0.0.1:8000/api/v1/register

Body (JSON):
{
  "name": "Nama Kamu",
  "email": "email@kamu.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

Setelah register, langsung bisa login dari halaman `/login`.

---

## RANGKUMAN URUTAN PERINTAH

Kalau semua sudah paham, ini versi singkatnya — copy-paste satu per satu di terminal (pastikan sudah di dalam folder `agrosys-backend`):

```bash
composer install
cp .env.example .env
# → edit .env: isi DB_PASSWORD dan tambah API key di bawah
php artisan key:generate
php artisan config:clear
php artisan cache:clear
php artisan migrate:status
php artisan serve
```

---

## TROUBLESHOOTING — KALAU ADA ERROR

### ❌ "Class not found" atau error autoload
```
composer dump-autoload
```

### ❌ "No application encryption key has been specified"
```
php artisan key:generate
```

### ❌ "Access denied for user 'root'@'localhost'"
→ Password MySQL kamu salah. Buka phpMyAdmin, cek username dan password yang dipakai, lalu update di `.env`.

### ❌ "Unknown database 'db_agrosys'"
→ Database belum dibuat atau nama salah. Ulangi Langkah 1, pastikan nama database persis `db_agrosys`.

### ❌ Halaman muncul tapi fitur AI tidak jalan
→ API key belum ditambahkan ke `.env`. Pastikan baris `GROQ_API_KEY` dan `OPENROUTER_API_KEY` sudah ada, lalu jalankan `php artisan config:clear` lagi.

### ❌ "php artisan" tidak dikenali
→ PHP belum terdaftar di PATH. Kalau pakai XAMPP, coba jalankan dari: `C:\xampp\php\php.exe artisan serve`
Atau tambahkan XAMPP PHP ke PATH Windows (search di Google: "add xampp php to windows path").

### ❌ Port 8000 sudah dipakai
```
php artisan serve --port=8001
```
Lalu buka `http://127.0.0.1:8001/login`

---

## CATATAN PENTING

- Jangan share atau commit file `.env` ke GitHub
- API key di file ini bisa kehabisan quota — kalau AI tidak jalan, lapor ke temanmu
- Server harus tetap nyala (`php artisan serve`) selama kamu pakai aplikasi
- Kalau pull update terbaru dari GitHub, selalu jalankan `composer install` dan `php artisan config:clear` setelahnya
