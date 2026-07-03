<?php

use App\Http\Controllers\RedirectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('main');
});

Route::get('/{code}', RedirectController::class)->name('short_url.redirect');
