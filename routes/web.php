<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('dashboard.index'));

require __DIR__.'/preview.php';
