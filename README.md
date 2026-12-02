# Dokumentasi API: backend-test4 (Trip & Activity)

Kumpulan request untuk menguji backend yang mengelola **trip (perjalanan)** beserta **activity (aktivitas)** di dalamnya, lengkap dengan autentikasi pengguna.

## Informasi Umum

- **Base URL:** `http://localhost:8000/api`
    
- **Header wajib:** `Accept: application/json`
    
- **Autentikasi:** Bearer Token (didapat dari endpoint login). Kirim pada header `Authorization: Bearer` .
    
- **Format body:** JSON
    

## 1\. Autentikasi

| Request | Method | Endpoint | Auth | Body |
| --- | --- | --- | --- | --- |
| register(a), register(b) | POST | `/register` | Tidak | `name`, `email`, `password`, `password_confirmation` |
| login(a), login(b) | POST | `/login` | Tidak | `email`, `password` |
| logout | POST | `/logout` | Bearer | Kosong |

Akun (a) dan (b) dipakai untuk menguji dua pengguna berbeda, misalnya untuk memeriksa hak akses atas trip milik pengguna lain.

Contoh body register:

``` json
{
  "name": "zuhair",
  "email": "zuhair@test.com",
  "password": "password123",
  "password_confirmation": "password123"
}

 ```

## 2\. Trip

| Request | Method | Endpoint | Auth | Keterangan |
| --- | --- | --- | --- | --- |
| trip-store | POST | `/trips` | Bearer | Membuat trip baru |
| trip-index | GET | `/trips` | Bearer | Daftar trip milik pengguna |
| trip-index/public | GET | `/trips/public` | Tidak | Daftar trip yang bersifat publik |
| trip-show{id} | GET | `/trips/{id}` | Bearer | Detail satu trip |
| trip-update{id} | PUT | `/trips/{id}` | Bearer | Mengubah trip, contoh body: `{"title": "Go To Bromo [update]"}` |
| trip-duplicate{id} | POST | `/trips/{id}/duplicate` | Bearer | Menggandakan trip |
| trip-confirm{id} | POST | `/trips/{id}/confirm` | Bearer | Mengonfirmasi trip |
| trip-delete{id} | DELETE | `/trips/{id}` | Bearer | Menghapus trip |

## 3\. Activity

| Request | Method | Endpoint | Auth | Keterangan |
| --- | --- | --- | --- | --- |
| activity-store | POST | `/trips/{tripId}/activities` | Bearer | Menambah activity ke trip |
| activity-index | GET | `/trips/{tripId}/activities` | Bearer | Daftar activity dalam trip |
| activity-update{id} | PUT | `/activities/{id}` | Bearer | Mengubah activity |
| activity-delete{id} | DELETE | `/activities/{id}` | Bearer | Menghapus activity |

## Alur Penggunaan yang Disarankan

1. `register(a)` lalu `login(a)`, simpan token yang diterima.
    
2. `trip-store` untuk membuat trip, lalu `activity-store` untuk menambah activity.
    
3. `trip-index`, `trip-show{id}`, `activity-index` untuk melihat data.
    
4. `trip-update{id}`, `activity-update{id}`, `trip-duplicate{id}`, `trip-confirm{id}` untuk mengubah data.
    
5. `activity-delete{id}`, `trip-delete{id}` untuk menghapus data.
    
6. `logout` untuk mengakhiri sesi.
