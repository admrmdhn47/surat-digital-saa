# Panduan Deployment Website Surat Digital ke Vercel Hobby (Gratis)

Panduan ini disusun langkah demi langkah dengan bahasa sederhana agar Anda dapat men-deploy website surat digital Laravel 12 ini ke **Vercel Hobby ($0 / gratis)** menggunakan link HTTPS publik tanpa perlu membeli domain.

> **Catatan sebelum mulai:**
> - Pastikan Anda sudah mengisi isi surat asli Anda di file `config/letter.php`.
> - Letakkan dua file audio lokal Anda di folder `public/audio/`:
>   - `public/audio/letter-music.mp3` (disarankan 1–3 MB, MP3 128–192 kbps)
>   - `public/audio/jatuh-suka.mp3` (disarankan 3–5 MB, MP3 128–192 kbps)
> - Ingat: `noindex` dan `robots.txt` hanya mencegah website muncul di Google. Siapa pun yang memiliki link tetap bisa membuka website.

---

## 1. Membuat Akun GitHub

1. Buka [https://github.com](https://github.com) lalu klik **Sign up**.
2. Masukkan email aktif, buat kata sandi, dan pilih username.
3. Selesaikan verifikasi email hingga Anda masuk ke halaman utama GitHub.

---

## 2. Membuat Private Repository

Gunakan **Private Repository** agar isi surat di `config/letter.php` dan file audio pribadi tidak dapat dilihat orang lain di GitHub.

1. Di kanan atas GitHub, klik ikon **`+`** → pilih **New repository**.
2. Isi **Repository name**, misalnya: `sebuah-surat` (gunakan nama netral).
3. Pada bagian visibilitas, pilih **Private** (wajib untuk menjaga privasi).
4. **Jangan** centang *Add a README file* atau *.gitignore* (karena proyek sudah memilikinya).
5. Klik **Create repository**.
6. Salin URL repository yang muncul, misalnya: `https://github.com/username-anda/sebuah-surat.git`.

---

## 3. Cara Mengunggah Project ke GitHub

Buka PowerShell / Terminal di folder proyek `d:\surat ucapan`, lalu jalankan perintah berikut satu per satu:

```powershell
git init
git add .
git status
```

Periksa daftar file pada `git status` (pastikan file `.env` **tidak** muncul). Jika sudah aman, lanjutkan:

```powershell
git commit -m "Initial commit website surat digital"
git branch -M main
git remote add origin https://github.com/username-anda/sebuah-surat.git
git push -u origin main
```

*(Jika diminta login GitHub di Windows, ikuti jendela login browser yang muncul.)*

---

## 4. File yang TIDAK Boleh Diunggah ke GitHub

File berikut sudah otomatis diblokir oleh `.gitignore`, namun selalu periksa ulang sebelum `git push`:

- `.env`, `.env.backup`, `.env.production` — berisi `APP_KEY` dan konfigurasi rahasia lokal.
- `/vendor` — library PHP (akan diinstal otomatis oleh Vercel saat deploy).
- `/node_modules` — library JavaScript (akan diinstal otomatis oleh Vercel saat build).
- `/public/build` — hasil kompilasi Vite lokal (akan dibangun ulang otomatis oleh Vercel melalui `npm run build`).
- File log (`*.log`) dan cache lokal.

---

## 5. Membuat Akun Vercel (Paket Hobby — Gratis)

1. Buka [https://vercel.com/signup](https://vercel.com/signup).
2. Pilih paket **Hobby** (*I'm working on personal projects* — gratis \$0/bulan, tanpa kartu kredit).
3. Klik **Continue with GitHub** agar langsung terhubung dengan akun GitHub Anda.

---

## 6. Menghubungkan GitHub ke Vercel

1. Saat pertama kali masuk, Vercel akan meminta izin mengakses akun GitHub Anda.
2. Pilih **Only select repositories**, lalu pilih repository `sebuah-surat` saja (lebih aman daripada memberi akses ke semua repo).
3. Klik **Install / Authorize**.

---

## 7. Mengimpor Repository ke Vercel

1. Di dashboard Vercel, klik **Add New...** → **Project**.
2. Cari repository `sebuah-surat`, lalu klik **Import**.
3. Pada bagian **Project Name**, pilih nama yang netral dan manis (nama ini akan menjadi bagian dari URL, misalnya `sebuah-surat.vercel.app`).

---

## 8. Mengatur Environment Variables

Sebelum menekan tombol Deploy, buka bagian **Environment Variables** pada halaman konfigurasi proyek Vercel, lalu tambahkan variabel berikut:

| Key | Value | Keterangan |
| :--- | :--- | :--- |
| `APP_KEY` | *(hasil generate baru)* | Jalankan `php artisan key:generate --show` di komputer lokal Anda, lalu salin seluruh teks mulai dari `base64:...` |
| `APP_URL` | `https://nama-proyek-anda.vercel.app` | Sesuaikan dengan URL proyek Vercel Anda |
| `APP_ENV` | `production` | Mode produksi |
| `APP_DEBUG` | `false` | Wajib `false` agar pesan error sensitif tidak tampil |

> **Catatan:** Variabel serverless seperti `VIEW_COMPILED_PATH`, `APP_CONFIG_CACHE`, `SESSION_DRIVER=cookie`, `CACHE_STORE=array`, dan `LOG_CHANNEL=stderr` sudah diatur otomatis di dalam file `vercel.json`.

---

## 9. Mengatur Deployment

Biarkan pengaturan **Framework Preset** pada **Other** (karena `vercel.json` sudah mengatur semuanya secara otomatis):

- **Build Command**: otomatis menggunakan `npm run build` dari `vercel.json`.
- **Output Directory**: otomatis menggunakan `public` dari `vercel.json`.
- **Root Directory**: biarkan kosong (`./`).

---

## 10. Deploy Pertama

1. Klik tombol **Deploy**.
2. Tunggu proses build selesai (biasanya sekitar 1–2 menit). Vercel akan menjalankan:
   - Instalasi dependency Node.js & build Vite (`npm run build`).
   - Instalasi dependency PHP Composer & packaging `api/index.php` dengan runtime komunitas `vercel-php@0.9.0`.
3. Jika berhasil, Anda akan melihat halaman konfirmasi **Congratulations!**.

---

## 11. Mendapatkan URL Website

1. Klik tombol **Visit** atau salin domain publik yang muncul di dashboard proyek (contoh: `https://sebuah-surat.vercel.app`).
2. Pastikan URL menggunakan **`https://`** (SSL aktif otomatis dari Vercel).
3. Jika URL final berbeda dari yang Anda masukkan di `APP_URL` pada langkah 8, perbarui `APP_URL` di **Settings → Environment Variables**, lalu klik **Redeploy** di tab **Deployments**.

---

## 12. Menguji Website di HP

Buka URL website langsung dari browser HP (Chrome di Android / Safari di iPhone):

- Periksa apakah sampul surat, amplop, dan tombol **"Buka surat"** tampil rapi dan tidak melebar ke samping.
- Ketuk **"Buka surat"** dan pastikan animasi amplop berjalan halus lalu masuk ke Scene 1.
- Uji tombol **"Lanjut membaca"** dan **"Kembali"** dari Scene 1 hingga Scene 4, lalu masuk ke Halaman Penutup.

---

## 13. Menguji Link dari WhatsApp

1. Kirim link `https://...vercel.app` ke chat pribadi Anda sendiri di WhatsApp (fitur *Message Yourself*).
2. Perhatikan kotak preview link yang muncul: pastikan judul & deskripsinya tetap netral (*"Sebuah Surat"* / *"Buka tautan ini di waktu yang tenang."*) dan **tidak membocorkan isi surat**.
3. Ketuk link langsung dari WhatsApp (in-app browser) dan coba baca dari Cover hingga Ending untuk memastikan tampilan tetap nyaman.

---

## 14. Menguji Kedua Musik

1. Pastikan volume HP menyala (di iPhone, matikan tombol *Silent Mode* di sisi HP jika suara tidak terdengar).
2. Ketuk **"Buka surat"** → **Musik 1 (`letter-music.mp3`)** harus mulai mengalun lembut (*fade-in*).
3. Berpindah Scene 1 → 2 → 3 → 4 → pastikan Musik 1 **tidak mengulang dari awal** dan kontrol Play/Pause/Mute/Volume di pojok kanan atas berfungsi.
4. Masuk ke Halaman Penutup → pastikan Musik 1 pelan-pelan memudar lalu berhenti, dan Musik 2 **tidak langsung berputar otomatis**.
5. Ketuk **"Putar lagu"** → **Musik 2 (`jatuh-suka.mp3`)** harus mulai mengalun lembut (*fade-in*), bisa dijeda (*pause*), dan ketika dilanjutkan tidak mengulang dari detik ke-0.

---

## 15. Troubleshooting Error Umum

| Masalah | Kemungkinan Penyebab | Solusi |
| :--- | :--- | :--- |
| **500 Internal Server Error** | `APP_KEY` belum diisi atau tidak valid | Buka **Settings → Environment Variables**, pastikan `APP_KEY` terisi lengkap (`base64:...`), lalu **Redeploy**. Cek juga tab **Logs** di Vercel untuk detail error. |
| **Tampilan polos tanpa CSS / animasi tidak jalan (404 `/build/...`)** | Build Vite belum berjalan atau `APP_URL` salah | Pastikan `buildCommand` adalah `npm run build` dan `outputDirectory` adalah `public` (sesuai `vercel.json`), lalu **Redeploy** dengan opsi *Clear Build Cache*. |
| **Status "File audio belum tersedia"** | File `.mp3` belum diletakkan di `public/audio/` atau nama file tidak persis sama | Pastikan nama file tepat `public/audio/letter-music.mp3` dan `public/audio/jatuh-suka.mp3` (huruf kecil semua), lalu `git add`, `git commit`, dan `git push`. |
| **Musik tidak langsung bunyi di HP** | Kebijakan hemat data / mode senyap browser mobile | Ketuk ikon Play pada kontrol musik di kanan atas (atau tombol **"Putar lagu"** di halaman penutup). |
| **Preview WhatsApp masih menampilkan teks lama** | Cache preview WhatsApp | Ubah sedikit parameter query saat uji coba (misalnya `?v=2`) atau tunggu cache WhatsApp diperbarui. |

---

## 16. Cara Menghapus Deployment Apabila Sudah Tidak Digunakan

Jika suatu saat surat sudah selesai dibaca dan Anda ingin menutup akses link secara permanen:

1. Buka dashboard [Vercel](https://vercel.com/dashboard) dan pilih proyek surat Anda.
2. Masuk ke tab **Settings** → gulir ke bagian paling bawah (**Delete Project**).
3. Ketik nama proyek dan frasa konfirmasi yang diminta, lalu klik **Delete**.
4. *(Opsional)* Jika ingin menghapus kode di GitHub juga, buka repository di GitHub → **Settings** → **Danger Zone** → **Delete this repository**.
