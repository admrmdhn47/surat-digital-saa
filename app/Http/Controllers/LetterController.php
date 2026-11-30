<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class LetterController extends Controller
{
    public function show(): View
    {
        $letter = config('letter');

        return view('letter.index', [
            'letter' => $letter,
        ]);
    }
}
