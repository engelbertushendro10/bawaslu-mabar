# Backend Absensi Bawaslu Manggarai Barat (PHP Native)

## 1) Setup (Laragon)
- Folder: `C:\laragon\www\backend-absensi-bawaslu-mabar`
- Buat database MySQL: `backend_absensi_bawaslu_mabar`
- Import schema: `migrations/schema.sql`
  - Jika import error (FK / urutan table), pastikan pakai file schema terbaru (sudah menggunakan `FOREIGN_KEY_CHECKS=0` dan menambah FK setelah semua tabel dibuat).

## 2) Konfigurasi
Buat file `app/Config/.env`:
```env
APP_TIMEZONE=Asia/Jakarta
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=backend_absensi_bawaslu_mabar
DB_USER=root
DB_PASS=
FACE_THRESHOLD=0.92
```

## 3) Admin Dashboard
- Jika belum ada admin, buka `/admin/setup` untuk membuat admin pertama.
- Setelah itu login di `/admin/login`.

## 3b) Migrasi (kalau schema lama)
- Jika database kamu sudah terlanjur import schema lama, jalankan `migrations/alter_add_face_and_events.sql`.

## 4) API (Android)
- `POST /api/v1/auth/login` -> `{ nip, password, device_name? }`
- `POST /api/v1/auth/logout` (Bearer token)
- `GET /api/v1/me` (Bearer token)
- `GET /api/v1/config/geofence`
- `GET /api/v1/face/me` (Bearer token)
- `POST /api/v1/face/enroll` -> `{ model?, embedding_b64 }`
- `POST /api/v1/attendance/checkin` -> `{ lat, lng }`
- `POST /api/v1/attendance/checkout` -> `{ lat, lng }`
- `GET /api/v1/attendance/today`
- `GET /api/v1/attendance/history?from_date=YYYY-MM-DD&to_date=YYYY-MM-DD`
- `POST /api/v1/attendance/events` -> offline sync batch
- `POST /api/v1/leave/request` -> `{ type, start_date, end_date, reason? }`
- `GET /api/v1/leave/mine`

Semua API response JSON.


lokasi: -8.484076159209247, 119.89248672845402
