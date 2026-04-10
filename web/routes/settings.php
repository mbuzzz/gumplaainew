<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('settings')->name('settings.')->group(function (): void {
    // Placeholder for school and system settings routes.
});
