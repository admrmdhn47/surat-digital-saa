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
    | Interactive Intro (Slide 1–4 Sebelum Sampul Surat Utama / Slide 5)
    |--------------------------------------------------------------------------
    */
    'intro' => [
        'total_steps' => 5,
        'slides' => [
            [
                'step' => 1,
                'mood' => 'playful',
                'lines' => [
                    'Hei, Saa. Sebentar.',
                    'Ada sesuatu yang mau kusampaikan.',
                    'Tapi sebelum itu, pilih dulu.',
                ],
                'choices' => [
                    [
                        'label' => 'Ya, lanjut',
                        'response' => 'Oke, santai.',
                    ],
                    [
                        'label' => 'Apaan?',
                        'response' => 'Sabar, sebentar.',
                    ],
                ],
            ],
            [
                'step' => 2,
                'mood' => 'playful',
                'lines' => [
                    'Kok buru-buru?',
                    'Belum apa-apa, sudah penasaran.',
                ],
                'button' => [
                    'label' => 'Lanjut',
                    'response' => 'Yaudah, lanjut.',
                ],
            ],
            [
                'step' => 3,
                'mood' => 'playful',
                'lines' => [
                    'Sebenarnya...',
                    'Nggak ada apa-apa sih di halaman ini.',
                    'Cuma pengen bikin kamu nunggu sebentar.',
                ],
                'button' => [
                    'label' => 'Serius?',
                    'response' => 'Hehe, iya. Sedikit iseng.',
                ],
            ],
            [
                'step' => 4,
                'mood' => 'sincere',
                'lines' => [
                    'Oke, maaf.',
                    'Aku nggak mau bikin kamu kesal.',
                    'Sebenarnya ada sesuatu yang mau kusampaikan. Mungkin lebih baik kamu baca sendiri.',
                ],
                'button' => [
                    'label' => 'Oke, mana?',
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Halaman 1 — Cover / Sampul Amplop (Slide 5)
    |--------------------------------------------------------------------------
    */
    'cover' => [
        'headline' => 'Ada sesuatu yang ingin kusampaikan.',
        'envelope_aria_label' => 'Buka surat',
        'seal_initials' => 'S',
    ],

    /*
    |--------------------------------------------------------------------------
    | Isi Surat (Satu Halaman Panjang dengan Efek Mengetik)
    |--------------------------------------------------------------------------
    | Setiap elemen mewakili satu paragraf yang akan diketik secara berurutan.
    */
    'content' => [
        'paragraphs' => [
            [
                'text' => 'Hai, apa kabar?...',
                'style' => 'opening',
            ],
            [
                'text' => 'Semoga hari-harimu selalu baik ya, meski aku tak pernah tahu bagaimana kamu melewatinya. Ada sesuatu yang ingin kusampaikan, meski mungkin terdengar aneh bagimu.',
                'style' => 'body',
            ],
            [
                'text' => 'Aku merindukanmu, sangat-sangat merindukanmu. Padahal kita belum pernah bertemu, dan sudah lama tidak saling sapa, bahkan belum pernah benar-benar menjadi dua orang yang saling mengenal. Tapi anehnya, rasa rinduku semakin kuat dan terus menguat setiap waktu.',
                'style' => 'body',
            ],
            [
                'text' => 'Kadang aku membayangkan, bagaimana rasanya jika suatu hari kita benar-benar bertemu? Jika namamu bukan lagi sekadar seseorang yang kukenal dari jauh, melainkan seseorang yang bisa kutanya tentang harinya, kudengar ceritanya, dan kusambut tawanya.',
                'style' => 'body',
            ],
            [
                'text' => 'Lucu ya? Merindukan seseorang yang belum pernah kita miliki.',
                'style' => 'italic',
            ],
            [
                'text' => 'Aku tak ingin mendahului takdir, tak ingin memaksakan pertemuan. Aku hanya ingin percaya bahwa jika memang ada jalan untuk kita, semesta akan menemukan cara mempertemukan dua orang yang selama ini hanya saling tahu, tanpa benar-benar mengenal.',
                'style' => 'body',
            ],
            [
                'text' => 'Sampai saat itu tiba, mungkin aku akan tetap menyimpan namamu dalam doa-doa sederhana. Bukan meminta kamu segera datang, melainkan semoga kamu selalu baik-baik saja, di mana pun kamu berada, dan semoga segala hal yang sedang kamu perjuangkan perlahan menemukan jalannya.',
                'style' => 'body',
            ],
            [
                'text' => 'Dan jika suatu hari nanti kita benar-benar bertemu, semoga aku bisa tersenyum dan berkata,',
                'style' => 'body',
            ],
            [
                'text' => '"Akhirnya, seseorang yang selama ini hanya kurindukan dari jauh, kini ada di hadapanku."',
                'style' => 'quote',
            ],
        ],
        'signature' => '— seseorang yang selalu merindukanmu. 🤍',
    ],

    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Typewriter
    |--------------------------------------------------------------------------
    | Ubah nilai milidetik (ms) di bawah ini jika ingin menyesuaikan tempo ketikan.
    */
    'typewriter' => [
        'start_delay_ms' => 2500,
        'char_delay_ms' => 80,
        'opening_pause_ms' => 4000,
        'comma_pause_ms' => 600,
        'period_pause_ms' => 1200,
        'question_pause_ms' => 1500,
        'exclamation_pause_ms' => 1200,
        'paragraph_pause_ms' => 2000,
        'signature_pause_ms' => 2200,
    ],

    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Audio (Satu Track Musik Latar)
    |--------------------------------------------------------------------------
    */
    'audio' => [
        'letter' => [
            'path' => 'audio/letter-music.mp3',
            'label' => 'Musik Latar',
            'volume' => 0.28,
        ],
        'fade_in_ms' => 3000,
        'controls' => [
            'play_label' => 'Putar musik',
            'pause_label' => 'Jeda musik',
            'mute_label' => 'Bisukan suara',
            'unmute_label' => 'Nyalakan suara',
            'playing_text' => 'Musik diputar',
            'paused_text' => 'Musik dijeda',
            'blocked_text' => 'Ketuk untuk memutar musik',
            'unavailable_text' => 'Audio belum tersedia',
        ],
    ],
];
