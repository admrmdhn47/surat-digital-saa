<?php

namespace Tests\Feature;

use Tests\TestCase;

class LetterContentTest extends TestCase
{
    public function test_single_page_letter_contains_exact_verbatim_text_and_no_scene_or_ending_flow(): void
    {
        $expectedParagraphs = [
            'Hai, apa kabar?...',
            'Semoga hari-harimu selalu baik ya, meski aku tak pernah tahu bagaimana kamu melewatinya. Ada sesuatu yang ingin kusampaikan, meski mungkin terdengar aneh bagimu.',
            'Aku merindukanmu, sangat-sangat merindukanmu. Padahal kita belum pernah bertemu, dan sudah lama tidak saling sapa, bahkan belum pernah benar-benar menjadi dua orang yang saling mengenal. Tapi anehnya, rasa rinduku semakin kuat dan terus menguat setiap waktu.',
            'Kadang aku membayangkan, bagaimana rasanya jika suatu hari kita benar-benar bertemu? Jika namamu bukan lagi sekadar seseorang yang kukenal dari jauh, melainkan seseorang yang bisa kutanya tentang harinya, kudengar ceritanya, dan kusambut tawanya.',
            'Lucu ya? Merindukan seseorang yang belum pernah kita miliki.',
            'Aku tak ingin mendahului takdir, tak ingin memaksakan pertemuan. Aku hanya ingin percaya bahwa jika memang ada jalan untuk kita, semesta akan menemukan cara mempertemukan dua orang yang selama ini hanya saling tahu, tanpa benar-benar mengenal.',
            'Sampai saat itu tiba, mungkin aku akan tetap menyimpan namamu dalam doa-doa sederhana. Bukan meminta kamu segera datang, melainkan semoga kamu selalu baik-baik saja, di mana pun kamu berada, dan semoga segala hal yang sedang kamu perjuangkan perlahan menemukan jalannya.',
            'Dan jika suatu hari nanti kita benar-benar bertemu, semoga aku bisa tersenyum dan berkata,',
            '"Akhirnya, seseorang yang selama ini hanya kurindukan dari jauh, kini ada di hadapanku."',
        ];
        $expectedSignature = '— seseorang yang selalu merindukanmu. 🤍';

        $actualParagraphs = array_column(config('letter.content.paragraphs'), 'text');
        $this->assertSame($expectedParagraphs, $actualParagraphs);
        $this->assertSame($expectedSignature, config('letter.content.signature'));

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('data-typewriter-output', false);
        $response->assertSee('data-letter-content=', false);

        foreach ($expectedParagraphs as $paragraph) {
            $response->assertSee($paragraph);
        }
        $response->assertSee($expectedSignature);

        // Pastikan alur scene & ending lama benar-benar sudah dihapus
        $response->assertDontSee('data-scene-index', false);
        $response->assertDontSee('data-scene-next', false);
        $response->assertDontSee('data-scene-prev', false);
        $response->assertDontSee('data-scene-counter', false);
        $response->assertDontSee('data-stage="ending"', false);
        $response->assertDontSee('Lanjut membaca');
        $response->assertDontSee('Untuk bagian terakhir...');
    }
}
