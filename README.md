# QuickChat Generator Image

QuickChat Generator Image adalah website sederhana untuk membuat gambar chat aesthetic/custom langsung dari teks.
User bisa mengganti warna bubble, background, nama, sampai foto profil sendiri lalu hasilnya otomatis menjadi gambar PNG.

## Fitur

* Generate gambar chat otomatis
* Custom warna background
* Custom warna bubble chat
* Custom warna nama
* Upload background sendiri
* Upload foto profil sendiri
* Pilihan profil default light/dark
* Hasil gambar otomatis responsive
* Export hasil ke PNG

## Teknologi

* HTML
* CSS
* JavaScript
* PHP Native
* GD Library PHP

## Tampilan

* Tema pink aesthetic
* Bubble chat rounded
* Shadow halus
* Responsive di HP dan desktop

## Cara Menjalankan

1. Simpan project di folder:

```bash
C:/xampp/htdocs/quickchat
```

2. Aktifkan:

* Apache
* PHP GD Extension

3. Jalankan lewat browser:

```bash
http://localhost/quickchat
```

## Struktur Folder

```bash
quickchat/
│
├── assets/
│   ├── profile_light.png
│   └── profile_dark.png
│
├── fonts/
│   └── arial.ttf
│
├── generated/
│
├── index.html
├── style.css
├── generate.php
└── script.js
```

## Catatan

* Pastikan folder `generated/` bisa ditulis.
* Pastikan file font tersedia.
* Jangan buka project menggunakan `file://`, gunakan `localhost`.

## Author

Dibuat untuk latihan project generator image sederhana menggunakan PHP Native dan GD Library.
