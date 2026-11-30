<?php

namespace Tests\Feature;

use Tests\TestCase;

class LetterScenesTest extends TestCase
{
    public function test_all_scenes_and_navigation_render_from_config(): void
    {
        $letter = config('letter');
        $scenes = $letter['scenes'];
        $totalFormatted = str_pad((string) count($scenes), 2, '0', STR_PAD_LEFT);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('data-scene-total="' . count($scenes) . '"', false);
        $response->assertSee('01 / ' . $totalFormatted);
        $response->assertSee('data-scene-prev', false);
        $response->assertSee('data-scene-next', false);
        $response->assertSee($letter['navigation']['next_label']);
        $response->assertSee($letter['navigation']['prev_label']);
        $response->assertSee($letter['navigation']['to_ending_label']);

        foreach ($scenes as $index => $scene) {
            $response->assertSee('data-scene-index="' . $index . '"', false);
            $response->assertSee($scene['label']);
            $response->assertSee($scene['title']);

            foreach ($scene['paragraphs'] as $paragraph) {
                $response->assertSee($paragraph);
            }
        }

        $response->assertSee('data-stage="ending"', false);
        $response->assertSee($letter['ending_intro']['lead']);
        $response->assertSee($letter['song']['title']);
        $response->assertSee($letter['song']['artist']);
        $response->assertSee('data-ending-prev', false);
    }

    public function test_scene_paragraphs_preserve_line_breaks_safely(): void
    {
        config()->set('letter.scenes', [
            [
                'label' => 'Uji Bait',
                'title' => 'Baris Baru',
                'paragraphs' => [
                    "Baris pertama\nBaris kedua",
                ],
            ],
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee("Baris pertama<br />\nBaris kedua", false);
        $response->assertSee('01 / 01');
    }
}
