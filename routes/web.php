<?php

use App\Http\Controllers\LetterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LetterController::class, 'show'])->name('letter.show');
