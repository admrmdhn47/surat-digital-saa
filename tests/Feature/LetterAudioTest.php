<?php

namespace Tests\Feature;

use Tests\TestCase;

class LetterAudioTest extends TestCase
{
    public function test_minimal_single_track_audio_control_renders_cleanly(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('data-audio-config=', false);
        $response->assertSee('letter-music.mp3', false);
        $response->assertSee('data-music-control', false);
        $response->assertSee('is-pill-hidden', false);
        $response->assertSee('data-audio-toggle', false);
        $response->assertSee('data-audio-mute', false);

        // Pastikan tidak ada track kedua, slider volume, equalizer, atau ending player
        $response->assertDontSee('jatuh-suka.mp3', false);
        $response->assertDontSee('data-audio-volume', false);
        $response->assertDontSee('data-audio-bars', false);
        $response->assertDontSee('data-ending-player', false);
    }

    public function test_audio_config_uses_gentle_volume_and_two_to_four_second_fade_in(): void
    {
        $this->assertFileExists(public_path('audio/README.md'));
        $this->assertGreaterThanOrEqual(0.20, config('letter.audio.letter.volume'));
        $this->assertLessThanOrEqual(0.35, config('letter.audio.letter.volume'));
        $this->assertGreaterThanOrEqual(2000, config('letter.audio.fade_in_ms'));
        $this->assertLessThanOrEqual(4000, config('letter.audio.fade_in_ms'));
    }
}
