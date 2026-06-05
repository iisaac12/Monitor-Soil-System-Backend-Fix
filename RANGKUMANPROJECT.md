# RANGKUMAN PROJECT AGROSYS
> Teknologi Integrasi Sistem — Referensi Ujian & Presentasi

---

## BAGIAN 1 — CARA TEST PROJECT VIA POSTMAN

### Persiapan Awal
1. Pastikan Laravel server berjalan:
   ```
   php artisan serve
   ```
   Server berjalan di: `http://127.0.0.1:8000`

2. Buka Postman, buat Collection baru bernama **"Agrosys API"**

3. Tambah variable di Collection:
   - `base_url` = `http://127.0.0.1:8000/api/v1`
   - `token` = *(diisi setelah login)*

---

### LANGKAH 1 — Register User (jika belum punya akun)
```
Method : POST
URL    : {{base_url}}/register
Body   : raw → JSON

{
  "name": "Hafiyyan",
  "email": "hafiyyan@email.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```
**Respons sukses:** `201 Created` + data user

---

### LANGKAH 2 — Login & Ambil Token
```
Method : POST
URL    : {{base_url}}/login
Body   : raw → JSON

{
  "email": "hafiyyan@email.com",
  "password": "password123"
}
```
**Respons sukses:** `200 OK` + `token`

> Salin nilai `token` dari respons, simpan ke variable `token` di Collection.

---

### LANGKAH 3 — Pasang Token di Semua Request Berikutnya
Di setiap request, tambahkan header:
```
Authorization : Bearer {{token}}
```
*(Bisa diset di Collection-level agar otomatis berlaku ke semua request)*

---

### LANGKAH 4 — Test Endpoint Satu Per Satu

#### A. Data User
```
GET {{base_url}}/user
→ Lihat data user yang sedang login
```

#### B. Plants (CRUD Lengkap)
```
GET    {{base_url}}/plants              → Ambil semua tanaman
POST   {{base_url}}/plants              → Tambah tanaman baru
GET    {{base_url}}/plants/{id}         → Lihat satu tanaman
PUT    {{base_url}}/plants/{id}         → Update tanaman
DELETE {{base_url}}/plants/{id}         → Hapus tanaman

Body POST/PUT (JSON):
{
  "user_id": 1,
  "plant_name": "Monstera",
  "ai_description": "Tanaman tropis berdaun besar",
  "ai_tips": "Siram 2x seminggu"
}
```

#### C. Daily Notes (CRUD Lengkap)
```
GET    {{base_url}}/notes               → Ambil semua catatan
POST   {{base_url}}/notes               → Tambah catatan
GET    {{base_url}}/notes/{id}          → Lihat satu catatan
PUT    {{base_url}}/notes/{id}          → Update catatan
DELETE {{base_url}}/notes/{id}          → Hapus catatan

Body POST (JSON):
{
  "plant_id": 1,
  "note_text": "Daun mulai menguning di bagian bawah",
  "date_recorded": "2026-06-03",
  "tags": "penyakit,daun"
}
```

#### D. Plant Logs
```
GET    {{base_url}}/logs                → Ambil semua log
POST   {{base_url}}/logs                → Simpan log baru

Body POST (JSON):
{
  "plant_name": "Monstera",
  "ai_result": "Tanaman sehat, siram 2x seminggu"
}
```

#### E. Tags
```
GET    {{base_url}}/tags                → Ambil semua tag
POST   {{base_url}}/tags                → Buat tag baru
DELETE {{base_url}}/tags/{id}           → Hapus tag

Body POST (JSON):
{
  "name": "hama"
}
```

#### F. AI — Analisis Gambar Tanaman
```
POST {{base_url}}/ai/analyze

Body (JSON):
{
  "prompt": "Identifikasi tanaman ini dan beri tips perawatannya",
  "image": "data:image/jpeg;base64,/9j/4AAQ...",
  "level": "sedang"
}
```
> Nilai `level`: `detail` / `sedang` / `rendah` / `singkat`

#### G. AI — Chat Tips Tanaman
```
POST {{base_url}}/ai/chat

Body (JSON):
{
  "messages": [
    { "role": "user", "text": "Bagaimana cara merawat tanaman kaktus?" }
  ],
  "level": "sedang"
}
```
> Untuk percakapan lanjutan, tambahkan riwayat di array `messages`.

---

### LANGKAH 5 — Test Validasi (Sengaja Kirim Data Salah)
Kirim request POST /notes tanpa field `note_text`:
```json
{ "plant_id": 1 }
```
**Respons yang diharapkan:** `422 Unprocessable Entity` + pesan error validasi

---

### LANGKAH 6 — Test Tanpa Token (Uji Autentikasi)
Kirim request ke endpoint manapun tanpa header Authorization.
**Respons yang diharapkan:** `401 Unauthorized`

---

---

## BAGIAN 2 — PERKIRAAN PERTANYAAN DOSEN

### Pertanyaan Konsep Dasar
1. **"Kenapa project ini pakai REST bukan SOAP?"**
   > REST lebih ringan, fleksibel, dan cocok untuk aplikasi web modern. Tidak butuh kontrak WSDL yang kaku, format JSON lebih ringan dari XML SOAP, dan mudah dikonsumsi oleh frontend JavaScript.

2. **"Apa itu Loose Coupling? Di mana penerapannya di project ini?"**
   > Loose coupling berarti modul tidak saling bergantung ketat. Di Agrosys: frontend (Blade + JS) dan backend (Laravel API) terpisah sepenuhnya. Frontend hanya tahu URL endpoint, bukan bagaimana backend memprosesnya. Kalau backend diganti framework lain, frontend tetap jalan selama endpoint sama.

3. **"Format data apa yang digunakan? Tunjukkan contohnya."**
   > JSON. Contoh respons: `{"status":"success","message":"...","data":{...}}`. Konsisten di semua endpoint.

4. **"Jelaskan HTTP Status Code yang dipakai di project ini."**
   > 200 OK (read/update sukses), 201 Created (store sukses), 401 Unauthorized (tidak ada token), 404 Not Found (data tidak ada), 422 Unprocessable Entity (validasi gagal), 502 Bad Gateway (AI eksternal tidak merespons).

5. **"Apa itu Token-Based Authentication? Bagaimana alurnya?"**
   > Client login → server buat token → token dikirim balik ke client → client simpan token → setiap request berikutnya bawa token di header Authorization: Bearer. Server validasi token tanpa perlu simpan sesi (stateless).

6. **"Kenapa endpoint dinamai `/plants` bukan `/getPlants` atau `/plant`?"**
   > Konvensi REST: menggunakan kata benda jamak, bukan kata kerja. Method HTTP (GET/POST/DELETE) sudah menjelaskan aksinya.

7. **"Apa itu API Versioning? Di mana implementasinya?"**
   > Versioning memastikan perubahan API tidak merusak client lama. Di project ini semua endpoint punya prefix `/api/v1/`. Kalau nanti ada perubahan besar, bisa buat `/api/v2/` tanpa ganggu yang sudah berjalan.

8. **"Jelaskan konsep API Gateway di project ini."**
   > PlantController bertindak sebagai gateway: menerima request dari frontend, lalu meneruskannya ke layanan AI eksternal (OpenRouter untuk analisis gambar, Groq untuk chat). Frontend tidak perlu tahu ada dua layanan AI berbeda — cukup hubungi satu endpoint Agrosys.

9. **"Apakah RBAC sudah diimplementasikan?"**
   > Sebagian. Field `role` sudah ada di tabel users dan model, endpoint GET `/user` mengembalikan role. Middleware pembatas akses berbasis role belum dipasang karena scope project masih single-user.

10. **"Bagaimana error handling di project ini?"**
    > Validasi input menggunakan `$request->validate()` Laravel — otomatis kembalikan 422 jika gagal. Untuk request ke AI eksternal, menggunakan pengecekan `$response->failed()` yang mengembalikan error terstruktur + field `debug` untuk developer.

### Pertanyaan Teknis Spesifik
- *"Tunjukkan salah satu Controller dan jelaskan tiap method-nya."* → Tunjuk `DailyNoteController.php`
- *"Bagaimana cara frontend mengonsumsi API ini?"* → Jelaskan `api.js` + Axios + token dari localStorage
- *"Apa itu Laravel Sanctum?"* → Library autentikasi Laravel untuk SPA dan API, menghasilkan token yang disimpan di tabel `personal_access_tokens`
- *"Coba tunjukkan validasi yang ada di salah satu endpoint."* → Buka `DailyNoteController@store` atau `PlantController@store`
- *"Jelaskan alur data dari klik tombol 'Simpan Catatan' sampai tersimpan di database."* → Klik → Axios POST → middleware auth Sanctum → Controller → validate → Model → database → JSON response → JS update DOM

---

---

## BAGIAN 3 — IMPLEMENTASI MATERI PER MODUL

---

### MODUL 02 — Format Data Pertukaran XML & JSON ✅ TERIMPLEMENTASI

**Konsep:** Interoperabilitas data antar sistem menggunakan format standar.

**Implementasi di Agrosys:**
- Seluruh komunikasi antara frontend dan backend menggunakan **format JSON**
- Semua response API mengikuti struktur konsisten:
  ```json
  {
    "status": "success",
    "message": "Data tanaman berhasil diambil",
    "data": { ... }
  }
  ```
- Frontend (`api.js`) mengirim data dalam format JSON (`Content-Type: application/json`) via Axios
- Backend Laravel otomatis melakukan serialisasi PHP array → JSON melalui `response()->json()`
- Field `ai_description`, `ai_tips`, `note_text` merupakan data yang dipertukarkan dalam format JSON antar lapisan sistem

**Bukti lokasi:** Semua method di `PlantController.php`, `DailyNoteController.php`, `AuthController.php`

---

### MODUL 03 — Konsep Web Service SOAP vs REST ✅ TERIMPLEMENTASI

**Konsep:** Arsitektur REST, HTTP Method, Loose Coupling, penamaan endpoint, HTTP Status Code.

**Implementasi di Agrosys:**

**REST Architecture:**
- Project menggunakan arsitektur REST murni — tidak ada SOAP, tidak ada WSDL
- Komunikasi melalui HTTP dengan format JSON

**HTTP Method yang digunakan:**
| Method | Endpoint | Fungsi |
|--------|----------|--------|
| GET | `/api/v1/plants` | Ambil semua tanaman |
| POST | `/api/v1/plants` | Buat tanaman baru |
| PUT | `/api/v1/plants/{id}` | Update tanaman |
| DELETE | `/api/v1/plants/{id}` | Hapus tanaman |
| POST | `/api/v1/login` | Autentikasi |
| GET | `/api/v1/notes` | Ambil semua catatan |

**Penamaan Endpoint (kata benda jamak):**
- `/plants`, `/notes`, `/logs`, `/tags` — bukan `/getPlant`, `/createNote`

**HTTP Status Code:**
- `200` — Read/Update berhasil
- `201` — Store berhasil (Created)
- `401` — Tidak ada token (Unauthorized)
- `404` — Data tidak ditemukan
- `422` — Validasi gagal (Unprocessable Entity)
- `502` — Gagal hubungi layanan AI eksternal (Bad Gateway)

**Loose Coupling:**
- Frontend (Blade + Axios) dan backend (Laravel) sepenuhnya terpisah
- Frontend hanya tahu alamat endpoint, tidak tahu implementasi backend
- Perubahan database/logic di backend tidak mempengaruhi frontend selama kontrak endpoint sama

**Bukti lokasi:** `routes/api.php`, semua Controller di `app/Http/Controllers/API/`

---

### MODUL 04 — REST CRUD ✅ TERIMPLEMENTASI

**Konsep:** Create, Read, Update, Delete melalui REST API dengan pola MVC.

**Implementasi di Agrosys:**

**Pola MVC:**
- **Model** → `app/Models/` (Plant, DailyNote, PlantLog, Tag, User)
- **View** → `resources/views/` (6 halaman Blade)
- **Controller** → `app/Http/Controllers/API/` (6 controller)

**CRUD per Resource:**

| Resource | C | R | U | D | Keterangan |
|----------|---|---|---|---|---|
| Plants | ✅ | ✅ | ✅ | ✅ | Full CRUD via API |
| Daily Notes | ✅ | ✅ | ✅ | ✅ | Full CRUD + UI |
| Plant Logs | ✅ | ✅ | — | — | Create & Read saja |
| Tags | ✅ | ✅ | — | ✅ | Tanpa update |
| Users | ✅ | ✅ | ✅ | — | Register, ambil profil, update folder |

**Routing:** Menggunakan `Route::apiResource()` Laravel yang otomatis generate 5 route (index, store, show, update, destroy)

**Bukti lokasi:** `routes/api.php`, `PlantController.php`, `DailyNoteController.php`

---

### MODUL 05 — Konsumsi REST dari Client ✅ TERIMPLEMENTASI

**Konsep:** Frontend mengonsumsi data dari backend API menggunakan tools HTTP client.

**Implementasi di Agrosys:**

**Library yang digunakan:** Axios (via CDN `cdn.jsdelivr.net/npm/axios`)

**File `public/js/api.js`** — Modul helper yang mengabstraksi semua pemanggilan API:
- `login(email, password)` → POST `/api/v1/login`
- `getPlants()` → GET `/api/v1/plants`
- `savePlantLog(name, result)` → POST `/api/v1/logs`
- `getNotes()` → GET `/api/v1/notes`
- Dan fungsi-fungsi lainnya

**Token Management:**
- Token disimpan di `localStorage` setelah login
- Setiap request API menyertakan header: `Authorization: Bearer {token}`

**Rendering Data ke UI:**
- Data JSON dari API dirender langsung ke DOM menggunakan JavaScript
- Contoh: hasil scan AI ditampilkan di `#ai-output`, daftar catatan dirender sebagai kartu HTML

**Alur konsumsi data (contoh Diary):**
```
User klik "Simpan Catatan"
→ JS ambil token dari localStorage
→ Axios POST /api/v1/notes dengan data + token
→ Backend proses & kembalikan JSON
→ JS ambil data dari response
→ Kartu baru ditambahkan ke DOM tanpa reload halaman
```

**Bukti lokasi:** `public/js/api.js`, `public/js/app.js`, semua file `*.blade.php` (bagian `<script>`)

---

### MODUL 06 — Validasi, Error Handling, dan Relasi API ✅ TERIMPLEMENTASI

**Konsep:** Validasi input, penanganan error agar sistem stabil, relasi antar data.

**Implementasi di Agrosys:**

**Validasi Input (`$request->validate()`):**
```php
// Contoh di PlantController@store
$validated = $request->validate([
    'user_id'    => 'required|exists:users,id',
    'plant_name' => 'required|string|max:255',
    'ai_tips'    => 'nullable|string',
]);
```
- Jika validasi gagal → Laravel otomatis return `422 Unprocessable Entity`
- Rule yang dipakai: `required`, `string`, `max`, `nullable`, `exists`, `array`, `in`

**Error Handling (try-catch):**
```php
// Contoh di PlantController@analyzeWithAI
if ($response->failed()) {
    return response()->json([
        'status'  => 'error',
        'message' => 'Gagal terhubung ke layanan AI',
        'debug'   => $response->json() ?? $response->body(),
    ], 502);
}
```
- Error dari AI eksternal ditangkap dan dikembalikan sebagai response terstruktur
- Frontend juga punya try-catch Axios untuk menampilkan pesan error ke user

**Relasi Antar Data:**
- `DailyNote` memiliki field `tags` (relasi ke sistem tag)
- `PlantLog` terhubung ke data tanaman melalui `plant_name`
- `notes` memiliki `plant_id` yang mereferensikan tabel `plants`

**Bukti lokasi:** `PlantController.php`, `DailyNoteController.php`, `TagController.php`

---

### MODUL 09 — Autentikasi REST API ✅ TERIMPLEMENTASI

**Konsep:** Token-Based Authentication yang stateless.

**Implementasi di Agrosys:**

**Library:** Laravel Sanctum (Personal Access Token)

**Alur Autentikasi:**
```
1. Client kirim POST /api/v1/login (email + password)
2. Server verifikasi credentials
3. Server buat token baru: $user->createToken('auth_token')->plainTextToken
4. Token dikirim ke client dalam respons JSON
5. Client simpan token di localStorage
6. Setiap request berikutnya: header Authorization: Bearer {token}
7. Middleware auth:sanctum di server validasi token
8. Jika valid → request dilanjutkan ke Controller
9. Jika tidak valid → 401 Unauthorized
```

**Stateless:** Server tidak menyimpan sesi. Token disimpan di tabel `personal_access_tokens` di database, diverifikasi setiap request.

**Proteksi Endpoint:**
```php
// routes/api.php
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('plants', PlantController::class);
    Route::apiResource('notes', DailyNoteController::class);
    // ... semua endpoint yang butuh login
});
```

**Logout:** Menghapus token dari localStorage di sisi client (`localStorage.removeItem('token')`)

**Bukti lokasi:** `AuthController.php`, `routes/api.php`, `login.blade.php` (script login), semua blade file (script logout)

---

### MODUL 10 — Role-Based Access Control (RBAC) ⚠️ SEBAGIAN TERIMPLEMENTASI

**Konsep:** Akses ke fitur dibatasi berdasarkan role pengguna.

**Yang sudah ada:**
- Field `role` tersedia di tabel `users` (migration `create_users_table`)
- Field `role` ada di `$fillable` User model
- Endpoint `GET /api/v1/user` mengembalikan data role pengguna
- Profil popup di Dashboard menampilkan role: `admin` / `user`

**Yang belum ada:**
- Middleware khusus yang memblokir endpoint berdasarkan role
- Perbedaan akses antara role admin dan user regular di level API

**Penjelasan untuk dosen:**
> Fondasi RBAC sudah disiapkan (struktur data dan pengiriman data role ke frontend). Implementasi penuh berupa middleware pembatas belum diterapkan karena scope project saat ini masih single-user dan fokus pada integrasi antar sistem.

**Bukti lokasi:** `app/Models/User.php`, `database/migrations/0001_01_01_000000_create_users_table.php`, `dashboard.blade.php` (popup role)

---

### MODUL 11 — API Gateway ✅ TERIMPLEMENTASI

**Konsep:** Satu pintu masuk yang meneruskan request ke berbagai layanan backend, termasuk autentikasi terpusat dan integrasi layanan eksternal.

**Implementasi di Agrosys:**

**PlantController sebagai Gateway ke Layanan AI Eksternal:**

Agrosys mengintegrasikan **dua layanan AI eksternal berbeda** melalui satu Controller:

| Layanan | Provider | Endpoint Internal | Fungsi |
|---------|----------|-------------------|--------|
| Analisis Gambar | OpenRouter (nvidia/nemotron-nano-12b-v2-vl:free) | `POST /api/v1/ai/analyze` | Identifikasi tanaman dari foto |
| Chat AI | Groq (llama-3.3-70b-versatile) | `POST /api/v1/ai/chat` | Tanya jawab tips tanaman |

**Alur Gateway:**
```
Frontend → POST /api/v1/ai/analyze
         → auth:sanctum cek token (proteksi terpusat)
         → PlantController@analyzeWithAI
         → forward ke OpenRouter API
         → hasil diformat ulang
         → kembalikan ke frontend
```

Frontend tidak perlu tahu ada OpenRouter atau Groq — hanya tahu ada endpoint Agrosys.

**Fitur Gateway yang diimplementasikan:**
- ✅ **Single entry point** — semua request masuk via `/api/v1`
- ✅ **Terpusat autentikasi** — middleware `auth:sanctum` berlaku di semua endpoint
- ✅ **Request forwarding** — meneruskan request ke layanan AI eksternal
- ✅ **Response transformation** — memformat ulang respons dari AI ke format standar Agrosys
- ✅ **Error handling terpusat** — jika layanan eksternal gagal, dikembalikan error standar `502`

**API Versioning (bagian dari Gateway):**
- Semua endpoint berada di prefix `/api/v1/`
- Memungkinkan pembuatan `/api/v2/` di masa depan tanpa breaking change

**Bukti lokasi:** `PlantController.php` (method `analyzeWithAI` dan `chatWithAI`), `routes/api.php`

---

### MODUL 12 — Dokumentasi dan Versioning API ✅ TERIMPLEMENTASI

**Konsep:** Versioning untuk backward compatibility, dokumentasi agar API mudah digunakan.

**Implementasi di Agrosys:**

**Versioning:**
- Semua endpoint menggunakan prefix `/api/v1/`:
  ```php
  Route::prefix('v1')->group(function () { ... });
  ```
- Jika di masa depan ada perubahan breaking (misal format response berubah), cukup buat group `v2` tanpa merusak client yang masih pakai `v1`

**Dokumentasi Informal:**
- Setiap method Controller diberi komentar tujuan:
  ```php
  // GET: Mengambil semua data tanaman
  // POST: Menyimpan data tanaman baru
  // PUT/PATCH: Memperbarui data tanaman
  // DELETE: Menghapus data tanaman
  ```
- Struktur response konsisten di seluruh API: `status`, `message`, `data`/`result`/`reply`
- File `RANGKUMANPROJECT.md` ini berfungsi sebagai dokumentasi manual

**Catatan:** Dokumentasi formal OpenAPI/Swagger belum diimplementasikan dalam bentuk file `.yaml`/`.json`, namun pola dan kontrak API sudah konsisten dan terdokumentasi secara manual.

**Bukti lokasi:** `routes/api.php` (prefix v1), semua file Controller (komentar method)

---

## RINGKASAN IMPLEMENTASI MODUL

| Modul | Topik | Status |
|-------|-------|--------|
| 02 | Format Data JSON | ✅ Penuh |
| 03 | REST Architecture, HTTP Method, Status Code | ✅ Penuh |
| 04 | CRUD + MVC + Routing | ✅ Penuh |
| 05 | Konsumsi REST dari Client (Axios) | ✅ Penuh |
| 06 | Validasi, Error Handling, Relasi | ✅ Penuh |
| 09 | Token-Based Authentication (Sanctum) | ✅ Penuh |
| 10 | Role-Based Access Control | ⚠️ Sebagian (fondasi ada, middleware belum) |
| 11 | API Gateway + Integrasi Layanan Eksternal | ✅ Penuh |
| 12 | Versioning API | ✅ Penuh |
