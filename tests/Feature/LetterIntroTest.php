<?php

namespace Tests\Feature;

use Tests\TestCase;

class LetterIntroTest extends TestCase
{
    public function test_intro_to_cover_flow_renders_exact_copy_without_slide_indicators(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('data-current-stage="intro"', false);
        $response->assertSee('data-stage="intro"', false);
        $response->assertSee('data-stage="cover"', false);

        // Pastikan seluruh indikator nomor slide sudah dihilangkan
        $response->assertDontSee('1 / 5');
        $response->assertDontSee('2 / 5');
        $response->assertDontSee('3 / 5');
        $response->assertDontSee('4 / 5');
        $response->assertDontSee('5 / 5');

        // Slide 1 (sapaan Saa dengan penekanan italic)
        $response->assertSee('Hei, <em class="italic font-normal text-espresso">Saa</em>. Sebentar.', false);
        $response->assertSee('Ada sesuatu yang mau kusampaikan.');
        $response->assertSee('Tapi sebelum itu, pilih dulu.');
        $response->assertSee('Ya, lanjut');
        $response->assertSee('Apaan?');
        $response->assertSee('Oke, santai.');
        $response->assertSee('Sabar, sebentar.');

        // Slide 2
        $response->assertSee('Kok buru-buru?');
        $response->assertSee('Belum apa-apa, sudah penasaran.');
        $response->assertSee('Lanjut');
        $response->assertSee('Yaudah, lanjut.');

        // Slide 3 (menggunakan kata "pengen")
        $response->assertSee('Sebenarnya...');
        $response->assertSee('Nggak ada apa-apa sih di halaman ini.');
        $response->assertSee('Cuma pengen bikin kamu nunggu sebentar.');
        $response->assertDontSee('Cuma pengin bikin kamu nunggu sebentar.');
        $response->assertSee('Serius?');
        $response->assertSee('Hehe, iya. Sedikit iseng.');

        // Slide 4 (mood shift sincere + teaser garis amplop non-interaktif)
        $response->assertSee('data-intro-mood="sincere"', false);
        $response->assertSee('intro-envelope-teaser', false);
        $response->assertSee('Oke, maaf.');
        $response->assertSee('Aku nggak mau bikin kamu kesal.');
        $response->assertSee('Sebenarnya ada sesuatu yang mau kusampaikan. Mungkin lebih baik kamu baca sendiri.');
        $response->assertSee('Oke, mana?');

        // Slide 5 (hanya amplop interaktif tanpa tulisan headline)
        $response->assertDontSee('Ada sesuatu yang ingin kusampaikan.');
        $response->assertSee('data-envelope', false);
        $response->assertSee('data-open-letter', false);
    }
}
