# Folder Audio — Digital Letter

Letakkan dua file audio lokal Anda di dalam direktori `public/audio/` ini:

## 1. `letter-music.mp3` — Musik Latar Membaca (Musik 1)
- **Fungsi**: Musik instrumental lembut, tenang, dan hangat yang mulai diputar secara perlahan (*fade-in*) setelah pengunjung menekan tombol **"Buka surat"**, dan terus mengalun mulus saat berpindah antar-scene surat.
- **Volume awal**: Lembut (~30%), dapat disesuaikan melalui kontrol musik minimalis.

## 2. `jatuh-suka.mp3` — Lagu Penutup (Musik 2)
- **Fungsi**: Lagu penutup (*"Jatuh Suka" — Tulus*) yang hanya diputar di halaman akhir setelah pengunjung menekan tombol **"Putar lagu"** (dengan Musik 1 berhenti total terlebih dahulu).

## Format & Ukuran yang Disarankan
- **Format**: `.mp3` (MPEG Audio Layer III, 44.1 kHz, stereo) untuk kompatibilitas terbaik di Android, iPhone (iOS Safari), dan in-app browser WhatsApp.
- **Bitrate**: `128 kbps` – `192 kbps` (suara tetap jernih namun ringan).
- **Ukuran file disarankan**:
  - `letter-music.mp3`: idealnya **1 MB – 3 MB** (durasi 1,5–3 menit, otomatis berulang lembut).
  - `jatuh-suka.mp3`: idealnya **3 MB – 5 MB** agar cepat dimuat pada jaringan seluler.

## Hak Cipta & Ketersediaan File
- File audio **harus disediakan sendiri oleh pemilik proyek** atau menggunakan audio dengan lisensi/izin yang sesuai.
- Jangan mengunduh atau menyertakan lagu berhak cipta dari sumber tidak resmi ke dalam repositori publik tanpa izin.
- Selama kedua file audio belum ditempatkan di folder ini, website tetap berjalan normal tanpa error.
