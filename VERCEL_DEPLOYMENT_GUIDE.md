# Panduan Deployment Website Surat Digital ke Vercel Hobby (Container + FrankenPHP)

Panduan ini disusun langkah demi langkah dengan bahasa sederhana agar Anda dapat men-deploy website surat digital Laravel 12 ini ke **Vercel Hobby (\$0 / gratis)** menggunakan **Vercel Container Runtime resmi (FrankenPHP + PHP 8.4)** dengan link HTTPS publik tanpa perlu membeli domain.

> **Kondisi proyek saat ini (sudah siap):**
> - Isi surat asli sudah terpasang di `config/letter.php`.
> - Pengantar interaktif **Slide 1–4** dan **Slide 5 (amplop utama)** sudah lengkap.
> - File musik **`public/audio/letter-music.mp3`** sudah tersedia (~3,63 MB, MP3 valid).
> - Seluruh aset **favicon** (desktop, mobile, Apple Touch Icon) sudah tersedia di `public/favicon.ico` dan `public/images/`.
> - Konfigurasi deployment menggunakan **Vercel Container Runtime (`Dockerfile` + `Caddyfile` + `dunglas/frankenphp:1-php8.4-alpine`)** yang didukung resmi oleh Vercel.
> - *Catatan privasi:* `noindex, nofollow` dan `robots.txt` mencegah website muncul di Google, tetapi **bukan password** — siapa pun yang memiliki link tetap bisa membuka surat.

---

## 1. Membuat Akun GitHub

1. Buka [https://github.com](https://github.com) lalu klik **Sign up**.
2. Masukkan email aktif, buat kata sandi, dan pilih username.
3. Selesaikan verifikasi email hingga masuk ke halaman utama GitHub.

---

## 2. Membuat Private Repository di GitHub

Wajib gunakan **Private Repository** agar isi surat pribadi di `config/letter.php` dan file musik tidak dapat dilihat orang lain di GitHub.

1. Di pojok kanan atas GitHub, klik **`+`** → **New repository**.
2. Isi **Repository name** dengan nama netral, misalnya `sebuah-surat`.
3. Pada pilihan visibilitas, pilih **Private**.
4. **Jangan** centang *Add a README file* atau *.gitignore* (karena proyek lokal sudah punya Git dan commit).
5. Klik **Create repository**, lalu salin URL repository Anda (contoh: `https://github.com/username-anda/sebuah-surat.git`).

---

## 3. Mengunggah Project ke GitHub Private

Proyek lokal Anda di `d:\surat ucapan` **sudah memiliki Git dan commit final di branch `main`**. Anda cukup menghubungkannya ke GitHub lalu melakukan `push`:

Buka PowerShell di folder `d:\surat ucapan`, lalu jalankan:

```powershell
git remote add origin https://github.com/username-anda/sebuah-surat.git
git push -u origin main
```

*(Jika muncul jendela login GitHub di Windows, selesaikan login seperti biasa.)*

---

## 4. File yang Otomatis Tidak Masuk Image Deployment

File sensitif dan folder berat sudah otomatis dikecualikan oleh `.gitignore`, `.dockerignore`, dan `.vercelignore`:
- `.env` (berisi `APP_KEY` lokal) — **tidak masuk Git maupun container image**.
- `/vendor` dan `/node_modules` — diinstal otomatis di dalam tahap build `Dockerfile`.
- `/public/build` — dibangun otomatis oleh Vite di dalam `Dockerfile`.
- `public/images/foto 1.png` — dikecualikan dari image container karena salinan resminya sudah ada di `public/images/favicon.png`.

---

## 5. Membuat Akun Vercel (Hobby — Gratis)

1. Buka [https://vercel.com/signup](https://vercel.com/signup).
2. Pilih paket **Hobby** (*personal / non-commercial*, gratis \$0/bulan, tanpa kartu kredit).
3. Klik **Continue with GitHub**.

---

## 6. Menghubungkan GitHub & Mengimpor Repository

1. Saat diminta izin GitHub, pilih **Only select repositories** → pilih repository `sebuah-surat` saja → **Install / Authorize**.
2. Di dashboard Vercel, klik **Add New...** → **Project**.
3. Klik **Import** pada repository `sebuah-surat`.
4. Isi **Project Name** dengan nama netral (ini akan menjadi alamat URL publik, misalnya `sebuah-surat.vercel.app`).

---

## 7. Mengatur Environment Variables di Vercel

Buka bagian **Environment Variables** sebelum klik Deploy, lalu tambahkan:

| Key | Value | Keterangan |
| :--- | :--- | :--- |
| `APP_KEY` | *(salin dari lokal)* | Jalankan `php artisan key:generate --show` di PowerShell lokal, salin seluruh teks mulai dari `base64:...` |
| `APP_URL` | `https://nama-proyek-anda.vercel.app` | Sesuaikan dengan URL proyek Vercel Anda |
| `APP_ENV` | `production` | Mode produksi |
| `APP_DEBUG` | `false` | Wajib `false` agar detail error tidak tampil ke pengunjung |

> Pengaturan stateless (`SESSION_DRIVER=cookie`, `CACHE_STORE=array`, `QUEUE_CONNECTION=sync`, `LOG_CHANNEL=stderr`) sudah diatur sebagai default di dalam `Dockerfile`.

---

## 8. Deploy Pertama

1. Biarkan **Framework Preset** sesuai deteksi otomatis dari `vercel.json` (**Container**).
2. Klik tombol **Deploy** dan tunggu sekitar 2–3 menit (build container pertama membangun Node Vite, Composer, dan FrankenPHP; deploy berikutnya akan jauh lebih cepat berkat cache).
3. Setelah status menjadi **Ready**, salin link HTTPS publik Anda (misalnya `https://sebuah-surat.vercel.app`).
4. Jika URL final berbeda dari `APP_URL` yang diisi di langkah 7, perbarui `APP_URL` di **Settings → Environment Variables**, lalu klik **Redeploy** di tab **Deployments**.

---

## 9. Verifikasi Website Setelah Online

Uji langsung di **HP Anda (Android/iPhone)** dan melalui **chat pribadi WhatsApp (*Message Yourself*)**:

1. **Preview Link WhatsApp**: Pastikan kotak preview hanya menampilkan judul netral (*"Sebuah Surat"*) dan tidak membocorkan isi surat.
2. **Favicon**: Pastikan logo asli Anda tampil di tab browser.
3. **Slide 1–4**: Uji semua tombol (*"Ya, lanjut"*, *"Apaan?"*, *"Lanjut"*, *"Serius?"*, *"Oke, mana?"*) — pastikan musik **belum** menyala pada Slide 1–4 dan tidak ada nomor slide.
4. **Slide 5 (Amplop)**: Pastikan hanya amplop interaktif yang tampil (tanpa tulisan tambahan).
5. **Membuka Surat & Musik**: Ketuk amplop → amplop terbuka, musik **`letter-music.mp3`** masuk perlahan (*fade-in* 3 detik), jeda 2,5 detik, lalu `"Hai, apa kabar?..."` mulai diketik perlahan dengan jeda 4 detik sebelum paragraf berikutnya.
6. **Scroll & Kontrol Musik**: Pastikan halaman surat nyaman di-scroll di HP dan tombol **Play/Pause** serta **Mute** di pojok kanan atas berfungsi tanpa menutupi tulisan.

---

## 10. Troubleshooting Singkat

- **500 Internal Server Error**: Periksa apakah `APP_KEY` sudah terisi lengkap (`base64:...`) di **Settings → Environment Variables**, lalu **Redeploy**. Cek tab **Logs** di dashboard Vercel untuk melihat pesan error detail.
- **Asset CSS/JS atau Audio 404**: Pastikan build `Dockerfile` di tab **Build Logs** Vercel selesai tanpa error pada tahap `npm run build` dan `composer install`.
- **Musik tidak langsung bunyi di HP**: Pastikan volume HP menyala (di iPhone, matikan *Silent Mode* di tombol samping) dan coba ketuk ikon Play di pojok kanan atas.

---

## 11. Cara Menghapus Deployment Jika Sudah Tidak Digunakan

1. Buka dashboard Vercel → pilih proyek Anda → **Settings**.
2. Gulir ke bawah ke bagian **Delete Project**, konfirmasi penghapusan, lalu klik **Delete**.
3. *(Opsional)* Hapus juga repository di GitHub melalui **Settings → Danger Zone → Delete this repository**.
