<?php

namespace Tests\Feature;

use Tests\TestCase;

class LetterCoverTest extends TestCase
{
    public function test_cover_page_renders_with_config_content_and_privacy_metadata(): void
    {
        $letter = config('letter');

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('noindex, nofollow', false);
        $response->assertSee($letter['meta']['title']);
        $response->assertSee($letter['cover']['eyebrow']);
        $response->assertSee($letter['cover']['headline']);
        $response->assertSee($letter['cover']['button_label']);
        $response->assertSee('data-stage="cover"', false);
        $response->assertSee('data-stage="letter"', false);
        $response->assertSee('data-envelope', false);
        $response->assertSee('data-open-letter', false);
    }
}
