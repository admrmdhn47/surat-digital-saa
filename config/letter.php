<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Metadata & Privasi Link Preview (WhatsApp / Sosial Media)
    |--------------------------------------------------------------------------
    | Gunakan judul dan deskripsi yang netral agar isi surat tidak langsung
    | terlihat saat link dibagikan secara pribadi.
    */
    'meta' => [
        'title' => 'Sebuah Surat',
        'description' => 'Ada sebuah catatan kecil untukmu.',
        'og_title' => 'Sebuah Surat',
        'og_description' => 'Buka tautan ini di waktu yang tenang.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Halaman 1 — Cover / Pembuka
    |--------------------------------------------------------------------------
    */
    'cover' => [
        'eyebrow' => 'Untuk seseorang yang mungkin tidak pernah tahu...',
        'headline' => 'Ada sesuatu yang ingin kusampaikan.',
        'button_label' => 'Buka surat',
        'seal_initials' => 'S',
        'hint' => 'Disarankan membuka dengan suara menyala',
    ],

    /*
    |--------------------------------------------------------------------------
    | Navigasi Scene
    |--------------------------------------------------------------------------
    */
    'navigation' => [
        'next_label' => 'Lanjut membaca',
        'prev_label' => 'Kembali',
        'to_ending_label' => 'Untuk bagian terakhir...',
    ],

    /*
    |--------------------------------------------------------------------------
    | Halaman 2 — Isi Surat (Bertahap per Scene)
    |--------------------------------------------------------------------------
    | Anda bebas menambah, mengurangi, atau mengubah urutan scene di bawah ini.
    | Setiap paragraf mendukung baris baru (\n) untuk bait atau jeda puitis.
    | Semua teks saat ini adalah placeholder sementara untuk Anda ganti sendiri.
    */
    'scenes' => [
        [
            'label' => 'Bagian Pertama',
            'title' => '[Placeholder Judul — Pembukaan]',
            'paragraphs' => [
                '[Placeholder paragraf 1: Tuliskan pembukaan hangat dan alasan mengapa surat digital ini dibuat.]',
                '[Placeholder paragraf 2: Anda dapat menambahkan konteks singkat agar penerima merasa tenang saat mulai membaca.]',
            ],
        ],
        [
            'label' => 'Bagian Kedua',
            'title' => '[Placeholder Judul — Isi Perasaan]',
            'paragraphs' => [
                '[Placeholder paragraf 1: Tuliskan inti perasaan yang ingin Anda sampaikan dengan tulus.]',
                '[Placeholder paragraf 2: Pisahkan menjadi beberapa paragraf pendek agar nyaman dibaca di layar HP.]',
            ],
        ],
        [
            'label' => 'Bagian Ketiga',
            'title' => '[Placeholder Judul — Hal yang Ingin Diungkapkan]',
            'paragraphs' => [
                '[Placeholder paragraf 1: Tuliskan hal-hal yang selama ini mungkin hanya tersimpan dan belum sempat terucap.]',
                '[Placeholder paragraf 2: Tetap gunakan bahasa yang jujur, lembut, dan mengalir alami.]',
            ],
        ],
        [
            'label' => 'Bagian Keempat',
            'title' => '[Placeholder Judul — Pesan Sebelum Penutup]',
            'paragraphs' => [
                '[Placeholder paragraf 1: Tuliskan pesan terakhir sebelum masuk ke halaman penutup dan lagu.]',
                '[Placeholder paragraf 2: Pastikan nadanya hangat dan tidak memberi tekanan bagi penerima.]',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Transisi Penutup & Lagu Akhir
    |--------------------------------------------------------------------------
    */
    'ending_intro' => [
        'lead' => 'Dan setelah semua kata ini...',
        'sublead' => 'Biarkan lagu ini menyampaikan sisanya.',
        'play_button' => 'Putar lagu',
    ],

    'song' => [
        'title' => 'Jatuh Suka',
        'artist' => 'Tulus',
    ],

    /*
    |--------------------------------------------------------------------------
    | Halaman Penutup (Ending Page)
    |--------------------------------------------------------------------------
    | Semua kalimat di bawah ini adalah placeholder sementara yang mudah diganti.
    | Baris baru (\n) pada closing_message akan tetap terjaga saat ditampilkan.
    */
    'ending_final' => [
        'eyebrow' => 'Penutup',
        'closing_message' => 'Dan jika suatu hari nanti kata-kata ini sampai kepadamu, semoga kamu tahu bahwa pernah ada seseorang yang menyimpan rasa ini dengan begitu tulus.',
        'footnote' => 'Terima kasih sudah meluangkan waktu untuk membaca sampai akhir.',
        'lines' => [
            'Tak ada yang perlu kamu jawab. Aku hanya ingin kamu tahu.',
        ],
        'signature' => '— seseorang yang menyimpan banyak kata.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Audio
    |--------------------------------------------------------------------------
    | Letakkan file audio lokal Anda di dalam folder public/audio/:
    | - public/audio/letter-music.mp3 (Musik 1: latar saat membaca)
    | - public/audio/jatuh-suka.mp3   (Musik 2: lagu penutup)
    */
    'audio' => [
        'letter' => [
            'path' => 'audio/letter-music.mp3',
            'label' => 'Musik Latar',
            'volume' => 0.30,
        ],
        'ending' => [
            'path' => 'audio/jatuh-suka.mp3',
            'label' => 'Jatuh Suka — Tulus',
            'volume' => 0.65,
        ],
        'fade_duration_ms' => 1800,
        'controls' => [
            'play_label' => 'Putar musik',
            'pause_label' => 'Jeda musik',
            'mute_label' => 'Bisukan suara',
            'unmute_label' => 'Nyalakan suara',
            'volume_label' => 'Atur volume musik',
            'playing_text' => 'Musik diputar',
            'paused_text' => 'Musik dijeda',
            'blocked_text' => 'Ketuk untuk memutar musik',
            'unavailable_text' => 'File audio belum tersedia',
            'ending_play_text' => 'Putar lagu',
            'ending_pause_text' => 'Jeda lagu',
            'ending_resume_text' => 'Lanjutkan lagu',
        ],
    ],
];
