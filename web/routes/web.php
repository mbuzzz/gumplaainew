<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/admin');
});

require __DIR__.'/auth.php';
require __DIR__.'/settings.php';
