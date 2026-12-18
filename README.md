# WebGIS Pariwisata Kabupaten Sumba Timur

**WebGIS Sumba Timur** adalah aplikasi pemetaan berbasis web yang menampilkan sebaran destinasi wisata di Kabupaten Sumba Timur, Nusa Tenggara Timur (mulai dari savana, pantai, air terjun, hingga kampung adat megalitikum), lengkap dengan direktori data dinamis dan integrasi layanan peta berlapis (GeoServer WMS).

Project ini dibuat untuk memenuhi **Responsi Praktikum Pemrograman Geospasial: Web 2026**, Program Studi Sarjana Terapan Sistem Informasi Geografis, Universitas Gadjah Mada.

---

## Identitas Mahasiswa
* **Nama:** Engelika Adriana Patinduka
* **NIM:** 25/568101/SV/27362
* **Program Studi:** Sarjana Terapan Sistem Informasi Geografis — UGM

---

## Tangkapan Layar (Alur Aplikasi)

### 1. Halaman Beranda — Bagian Utama (Hero)
Tampilan awal landing page WebGIS Sumba Timur dengan navigasi utama, deskripsi singkat wilayah, dan foto Bukit Warinding.
![Hero Beranda](assets/img/ss-1-hero.png)

### 2. Halaman Beranda — Konteks Wilayah & Arsitektur Sistem
Menampilkan ringkasan geografi Sumba Timur beserta foto Pantai Walakiri dan 4 poin fitur utama sistem WebGIS yang dibangun.
![Tentang & Arsitektur](assets/img/ss-2-tentang.png)

### 3. Halaman Beranda — Kategori Wisata
Pengelompokan wisata di Sumba Timur (Pantai, Savana & Bukit, Air Terjun, dan Kampung Adat) lengkap dengan thumbnail foto.
![Kategori Wisata](assets/img/ss-3-destinasi.png)

### 4. Halaman Beranda — Destinasi Unggulan (Bagian 1)
Daftar destinasi wisata pilihan yang ditarik langsung secara dinamis dari database MySQL.
![Destinasi Unggulan 1](assets/img/ss-4-destinasi.png)

### 5. Halaman Beranda — Destinasi Unggulan (Bagian 2)
Lanjutan tampilan kartu destinasi wisata lengkap dengan informasi kecamatan dan harga tiket.
![Destinasi Unggulan 2](assets/img/ss-5-destinasi.png)

### 6. Halaman Peta Interaktif (Leaflet & GeoServer WMS)
Visualisasi sebaran 12 titik destinasi wisata dengan *marker cluster*, pencarian lokasi, serta layer batas administrasi kecamatan (`sumba_timur:batas_kecamatan`) dan jaringan jalan (`sumba_timur:jalan`) dari GeoServer.
![Peta Interaktif](assets/img/ss-6-peta.png)

### 7. Halaman Direktori Data (CRUD)
Tabel data lengkap destinasi wisata beserta fitur tambah, ubah, dan hapus data yang terhubung langsung ke database MySQL.
![Direktori Data](assets/img/ss-7-data.png)

---

## Fitur Utama
* **Landing Page Editorial:** Menampilkan profil wilayah Kabupaten Sumba Timur, statistik dinamis dari database, kategori wisata, dan destinasi unggulan.
* **Peta Interaktif (Leaflet.js):** Visualisasi 12 titik destinasi wisata dengan *marker cluster* dan fitur pencarian lokasi (*Leaflet Search*).
* **Integrasi GeoServer WMS:** Menampilkan layer poligon batas administrasi kecamatan (`sumba_timur:batas_kecamatan`) dan jaringan jalan (`sumba_timur:jalan`).
* **Manajemen Data (CRUD):** Tambah, ubah, dan hapus data destinasi wisata yang terhubung langsung ke basis data MySQL dan otomatis ter-sinkronisasi ke peta dalam format GeoJSON.

---

## Teknologi yang Digunakan
* **Frontend:** HTML5, CSS3, Bootstrap 5.3, Leaflet.js
* **Backend:** PHP & MySQL
* **GIS Server:** GeoServer (WMS)
* **Format Data:** GeoJSON

---

## Struktur Folder
```text
webgis_sumba/
├── api/            # Endpoint GeoJSON untuk peta
├── assets/
│   ├── img/        # Aset foto destinasi & screenshot README
│   └── js/         # Script peta Leaflet & WMS (map.js)
├── config/         # Koneksi database MySQL (koneksi.php)
├── database/       # File SQL database
├── proses/         # Proses CRUD (input, edit, delete)
├── index.php       # Halaman utama (landing page)
├── map.php         # Halaman peta interaktif
├── data.php        # Halaman direktori & tabel data
└── README.md