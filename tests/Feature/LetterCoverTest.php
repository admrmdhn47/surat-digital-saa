<?php

namespace Tests\Feature;

use Tests\TestCase;

class LetterCoverTest extends TestCase
{
    public function test_cover_page_displays_only_interactive_envelope_without_headline_text(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('noindex, nofollow', false);
        $response->assertSee('data-stage="cover"', false);
        $response->assertSee('data-stage="letter"', false);
        $response->assertSee('data-envelope', false);
        $response->assertSee('data-open-letter', false);

        // Pastikan teks cover lama & indikator slide sudah dihapus sepenuhnya
        $response->assertDontSee('Ada sesuatu yang ingin kusampaikan.');
        $response->assertDontSee('Untuk seseorang yang mungkin tidak pernah tahu...');
        $response->assertDontSee('Disarankan membuka dengan suara menyala');
        $response->assertDontSee('>Buka surat<', false);
    }
}
