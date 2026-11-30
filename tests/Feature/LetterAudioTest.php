<?php

namespace Tests\Feature;

use Tests\TestCase;

class LetterAudioTest extends TestCase
{
    public function test_audio_controls_and_config_render_with_accessibility_attributes(): void
    {
        $letter = config('letter');

        $response = $this->get('/');

        $response->assertStatus(200);

        // Konfigurasi audio terpusat
        $response->assertSee('data-audio-config=', false);
        $response->assertSee('letter-music.mp3', false);
        $response->assertSee('jatuh-suka.mp3', false);

        // Kontrol Musik 1 minimalis (tersembunyi pada cover hingga surat dibuka)
        $response->assertSee('data-music-control', false);
        $response->assertSee('is-pill-hidden', false);
        $response->assertSee('data-audio-toggle', false);
        $response->assertSee('data-audio-mute', false);
        $response->assertSee('data-audio-volume', false);
        $response->assertSee('data-audio-bars', false);
        $response->assertSee($letter['audio']['controls']['play_label']);
        $response->assertSee($letter['audio']['controls']['mute_label']);
        $response->assertSee($letter['audio']['controls']['volume_label']);

        // Kontrol Musik 2 pada halaman ending
        $response->assertSee('data-ending-player', false);
        $response->assertSee('data-ending-play', false);
        $response->assertSee('data-ending-mute', false);
        $response->assertSee('data-ending-volume', false);
        $response->assertSee('data-ending-status', false);
        $response->assertSee($letter['ending_intro']['play_button']);
        $response->assertSee($letter['song']['title']);
        $response->assertSee($letter['song']['artist']);
    }

    public function test_audio_readme_exists_and_letter_volume_is_gentle(): void
    {
        $this->assertFileExists(public_path('audio/README.md'));
        $this->assertGreaterThanOrEqual(0.25, config('letter.audio.letter.volume'));
        $this->assertLessThanOrEqual(0.35, config('letter.audio.letter.volume'));
        $this->assertGreaterThanOrEqual(1500, config('letter.audio.fade_duration_ms'));
        $this->assertLessThanOrEqual(2000, config('letter.audio.fade_duration_ms'));
    }
}
