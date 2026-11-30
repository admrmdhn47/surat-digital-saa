<?php

namespace Tests\Feature;

use Tests\TestCase;

class LetterEndingTest extends TestCase
{
    public function test_ending_page_renders_config_content_and_preserves_audio_and_nav_hooks(): void
    {
        $letter = config('letter');

        $response = $this->get('/');

        $response->assertStatus(200);

        // Konten penutup dari config/letter.php
        $response->assertSee('data-stage="ending"', false);
        $response->assertSee($letter['ending_final']['eyebrow']);
        $response->assertSee($letter['ending_intro']['lead']);
        $response->assertSee($letter['ending_final']['closing_message']);
        $response->assertSee($letter['ending_intro']['sublead']);
        $response->assertSee($letter['song']['title']);
        $response->assertSee($letter['song']['artist']);
        $response->assertSee($letter['ending_intro']['play_button']);
        $response->assertSee($letter['ending_final']['footnote']);
        $response->assertSee($letter['ending_final']['signature']);

        foreach ($letter['ending_final']['lines'] as $line) {
            $response->assertSee($line);
        }

        // Hook Audio Manager Tahap 4 & navigasi kembali Tahap 3 tetap utuh
        $response->assertSee('data-ending-player', false);
        $response->assertSee('data-ending-play', false);
        $response->assertSee('data-ending-bars', false);
        $response->assertSee('data-ending-mute', false);
        $response->assertSee('data-ending-volume', false);
        $response->assertSee('data-ending-status', false);
        $response->assertSee('data-ending-prev', false);

        // Tidak ada form balasan atau tombol WhatsApp yang menekan penerima
        $response->assertDontSee('<form', false);
        $response->assertDontSee('wa.me', false);
    }

    public function test_ending_closing_message_preserves_line_breaks_safely(): void
    {
        config()->set('letter.ending_final.closing_message', "Baris penutup satu\nBaris penutup dua");

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee("Baris penutup satu<br />\nBaris penutup dua", false);
    }
}
