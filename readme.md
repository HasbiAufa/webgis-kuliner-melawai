# Melawai Eats — WebGIS Kuliner Melawai & Blok M

Aplikasi WebGIS berbasis **CodeIgniter 3** dan **Leaflet.js** untuk memetakan dan menampilkan katalog 15 destinasi kuliner halal di kawasan Kelurahan Melawai dan Blok M, Jakarta Selatan.

## Fitur Utama
- **Peta Interaktif (`Leaflet.js`)** — Menampilkan 15 titik koordinat kuliner dengan popup informasi singkat dan navigasi ke Google Maps.
- **Katalog Kuliner (`/katalog`)** — Tampilan grid kartu responsif dengan foto, rating, status halal, kisaran harga, kategori UMKM, dan preview deskripsi.
- **Filter & Pencarian Real-time** — Filter berdasarkan skala usaha (`Mikro`, `Kecil`, `Menengah`, `Korporasi`) serta pencarian cepat berdasarkan nama, menu, lokasi, atau rekomendasi kunjungan.
- **Modal Pop-up Detail** — Klik foto, nama kuliner, atau tombol **Detail** untuk melihat deskripsi lengkap, *tag* menu andalan, rekomendasi *cocok untuk*, jam operasional, kontak, koordinat, dan tombol rute Google Maps.
- **Berbasis JSON/GeoJSON** — Tidak memerlukan konfigurasi database MySQL; seluruh data dibaca langsung dari `assets/kuliner_melawai.json` dan `assets/kuliner_melawai.geojson`.

## Ringkasan Dataset
Total **15 titik kuliner** (seluruhnya berstatus **Halal**, rentang rating **4.4–5.0**, rata-rata **4.68**):
- **Menengah:** 5
- **Kecil:** 5
- **Mikro:** 3
- **Korporasi:** 2

Atribut data (18 kolom): `no`, `nama_kuliner`, `jenis_kuliner`, `alamat`, `status_halal`, `rating`, `jam_operasional`, `hari_operasional`, `kontak`, `jenis_layanan`, `jenis_umkm`, `kisaran_harga`, `lat`, `lng`, `foto`, `deskripsi`, `menu_andalan`, `cocok_untuk`.

## Teknologi yang Digunakan
- **Backend:** PHP (CodeIgniter 3)
- **Frontend:** HTML5, CSS3 (Plus Jakarta Sans), JavaScript (Vanilla)
- **Pemetaan:** Leaflet.js
- **Format Data:** JSON & GeoJSON (dikonversi dari Excel/Google Sheets)

## Struktur Folder Utama
```text
.
├── application/
│   ├── controllers/
│   │   └── Katalog.php
│   └── views/
│       └── katalog.php
├── assets/
│   ├── foto/
│   │   └── 1.jpeg ... 15.jpeg
│   ├── kuliner_melawai.json
│   └── kuliner_melawai.geojson
├── .gitignore
├── index.php
└── README.md